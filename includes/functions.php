<?php
// Ledger operations, stats collection, and customer functions

/**
 * Fetch dashboard financial stats for a user
 */
function get_dashboard_stats($pdo, $user_id) {
    try {
        $sql = "
            SELECT 
                COALESCE(SUM(CASE WHEN balance > 0 THEN balance ELSE 0 END), 0) AS total_receivable,
                COALESCE(SUM(CASE WHEN balance < 0 THEN ABS(balance) ELSE 0 END), 0) AS total_payable
            FROM (
                SELECT 
                    c.id,
                    COALESCE(SUM(CASE WHEN t.type = 'gave' THEN t.amount WHEN t.type = 'got' THEN -t.amount ELSE 0 END), 0) AS balance
                FROM customers c
                LEFT JOIN transactions t ON c.id = t.customer_id
                WHERE c.user_id = :user_id
                GROUP BY c.id
            ) AS customer_balances";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        $result = $stmt->fetch();

        $receivable = (float)$result['total_receivable'];
        $payable = (float)$result['total_payable'];
        $net = $receivable - $payable;

        return [
            'receivable' => $receivable,
            'payable' => $payable,
            'net' => $net
        ];
    } catch (PDOException $e) {
        return ['receivable' => 0, 'payable' => 0, 'net' => 0];
    }
}

/**
 * Fetch recent transactions for the dashboard
 */
function get_recent_transactions($pdo, $user_id, $limit = 5) {
    try {
        $sql = "
            SELECT t.*, c.name AS customer_name, c.phone AS customer_phone
            FROM transactions t
            JOIN customers c ON t.customer_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.transaction_date DESC, t.id DESC
            LIMIT :limit";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Fetch top customers based on outstanding balance (money to receive)
 */
function get_top_customers($pdo, $user_id, $limit = 5) {
    try {
        $sql = "
            SELECT c.*, 
                COALESCE(SUM(CASE WHEN t.type = 'gave' THEN t.amount WHEN t.type = 'got' THEN -t.amount ELSE 0 END), 0) AS balance,
                MAX(t.transaction_date) AS last_transaction
            FROM customers c
            LEFT JOIN transactions t ON c.id = t.customer_id
            WHERE c.user_id = :user_id
            GROUP BY c.id
            HAVING balance > 0
            ORDER BY balance DESC
            LIMIT :limit";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Fetch monthly analytics (Gave vs Got) for charts
 */
function get_monthly_analytics($pdo, $user_id) {
    try {
        // Fetch monthly gave (credit) and got (debit) for the past 6 months
        $sql = "
            SELECT 
                DATE_FORMAT(t.transaction_date, '%b %Y') AS month_name,
                DATE_FORMAT(t.transaction_date, '%Y-%m') AS month_key,
                SUM(CASE WHEN t.type = 'gave' THEN t.amount ELSE 0 END) AS total_gave,
                SUM(CASE WHEN t.type = 'got' THEN t.amount ELSE 0 END) AS total_got
            FROM transactions t
            WHERE t.user_id = :user_id AND t.transaction_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY month_key, month_name
            ORDER BY month_key ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Fetch customers with their current balance and metadata
 */
function get_customers_with_balances($pdo, $user_id, $search = '') {
    try {
        $params = ['user_id' => $user_id];
        $searchQuery = "";
        
        if (!empty($search)) {
            $searchQuery = " AND (c.name LIKE :search OR c.phone LIKE :search OR c.email LIKE :search) ";
            $params['search'] = '%' . $search . '%';
        }

        $sql = "
            SELECT c.*, 
                COALESCE(SUM(CASE WHEN t.type = 'gave' THEN t.amount WHEN t.type = 'got' THEN -t.amount ELSE 0 END), 0) AS balance,
                MAX(t.transaction_date) AS last_transaction_date,
                COUNT(t.id) AS transaction_count
            FROM customers c
            LEFT JOIN transactions t ON c.id = t.customer_id
            WHERE c.user_id = :user_id
            $searchQuery
            GROUP BY c.id
            ORDER BY c.name ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Fetch individual customer details and verify user ownership
 */
function get_customer_details($pdo, $customer_id, $user_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ? AND user_id = ?");
        $stmt->execute([$customer_id, $user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Fetch full transaction ledger history for a single customer
 */
function get_ledger_history($pdo, $customer_id, $user_id, $filters = []) {
    try {
        $params = ['customer_id' => $customer_id, 'user_id' => $user_id];
        $dateFilter = "";

        if (!empty($filters['start_date'])) {
            $dateFilter .= " AND t.transaction_date >= :start_date ";
            $params['start_date'] = $filters['start_date'];
        }
        if (!empty($filters['end_date'])) {
            $dateFilter .= " AND t.transaction_date <= :end_date ";
            $params['end_date'] = $filters['end_date'];
        }

        $sql = "
            SELECT t.*
            FROM transactions t
            WHERE t.customer_id = :customer_id AND t.user_id = :user_id
            $dateFilter
            ORDER BY t.transaction_date ASC, t.id ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $transactions = $stmt->fetchAll();

        // If filtering by dates, we must calculate the starting/previous balance
        // of transactions that occurred before the filter start date, to keep running balance accurate.
        $starting_balance = 0.0;
        if (!empty($filters['start_date'])) {
            $sql_prev = "
                SELECT COALESCE(SUM(CASE WHEN type = 'gave' THEN amount WHEN type = 'got' THEN -amount ELSE 0 END), 0) AS prev_balance
                FROM transactions
                WHERE customer_id = :customer_id AND user_id = :user_id AND transaction_date < :start_date";
            $stmt_prev = $pdo->prepare($sql_prev);
            $stmt_prev->execute([
                'customer_id' => $customer_id,
                'user_id' => $user_id,
                'start_date' => $filters['start_date']
            ]);
            $starting_balance = (float)$stmt_prev->fetchColumn();
        }

        // Calculate chronological running balance
        $balance = $starting_balance;
        foreach ($transactions as &$tx) {
            if ($tx['type'] === 'gave') {
                $balance += (float)$tx['amount'];
            } else {
                $balance -= (float)$tx['amount'];
            }
            $tx['running_balance'] = $balance;
        }

        return [
            'transactions' => array_reverse($transactions), // Return in descending order for list presentation
            'starting_balance' => $starting_balance,
            'final_balance' => $balance
        ];
    } catch (PDOException $e) {
        return ['transactions' => [], 'starting_balance' => 0, 'final_balance' => 0];
    }
}
?>
