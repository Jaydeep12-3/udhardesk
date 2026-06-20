<?php
// API endpoint: Add transaction (gave/got)
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../includes/auth.php';

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data payload.']);
    exit;
}

$customer_id = (int)($data['customer_id'] ?? 0);
$type = $data['type'] ?? '';
$amount = (float)($data['amount'] ?? 0.0);
$transaction_date = $data['transaction_date'] ?? '';
$description = trim($data['description'] ?? '');

// Validation
if (empty($customer_id)) {
    echo json_encode(['success' => false, 'message' => 'Customer selection is required.']);
    exit;
}

if ($type !== 'gave' && $type !== 'got') {
    echo json_encode(['success' => false, 'message' => 'Invalid transaction type.']);
    exit;
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Amount must be greater than zero.']);
    exit;
}

if (empty($transaction_date)) {
    echo json_encode(['success' => false, 'message' => 'Transaction date is required.']);
    exit;
}

try {
    // Verify customer owner check
    $cust_stmt = $pdo->prepare("SELECT id FROM customers WHERE id = ? AND user_id = ?");
    $cust_stmt->execute([$customer_id, $user_id]);
    if (!$cust_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Customer not found or unauthorized.']);
        exit;
    }

    // Insert transaction
    $stmt = $pdo->prepare("
        INSERT INTO transactions (customer_id, user_id, type, amount, description, transaction_date) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$customer_id, $user_id, $type, $amount, $description ?: NULL, $transaction_date]);

    echo json_encode([
        'success' => true, 
        'message' => 'Transaction recorded.',
        'transaction_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
