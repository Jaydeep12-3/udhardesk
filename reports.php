<?php
// Printable ledger report and CSV generator
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'print';

// Fetch customer details
$customer = get_customer_details($pdo, $customer_id, $user_id);
if (!$customer) {
    die("Error: Customer not found or access denied.");
}

// Get filters
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$filters = [
    'start_date' => $start_date,
    'end_date' => $end_date
];

// Fetch transaction history (in chronological order for report calculations)
$ledger_data = get_ledger_history($pdo, $customer_id, $user_id, $filters);
$transactions = $ledger_data['transactions']; // Returns descending, we want ascending for reports!
$transactions_asc = array_reverse($transactions);
$starting_balance = $ledger_data['starting_balance'];
$final_balance = $ledger_data['final_balance'];

// Handle CSV Export
if ($action === 'csv') {
    $filename = "ledger_" . preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($customer['name'])) . "_" . date('Ymd_His') . ".csv";
    
    // Set headers to trigger file download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Output UTF-8 BOM for Excel compatibility
    fputs($output, "\xEF\xBB\xBF");
    
    // Customer Info Metadata
    fputcsv($output, ["Ledger Report for " . $customer['name']]);
    fputcsv($output, ["Phone:", $customer['phone']]);
    fputcsv($output, ["Email:", $customer['email'] ?: 'N/A']);
    fputcsv($output, ["Generated At:", date('d M Y H:i:s')]);
    if (!empty($start_date) || !empty($end_date)) {
        fputcsv($output, ["Filter Period:", ($start_date ?: 'Start') . " to " . ($end_date ?: 'End')]);
    }
    fputcsv($output, []); // Blank line separator
    
    // Table Headers
    fputcsv($output, ["Date", "Description", "You Gave (Credit)", "You Got (Debit)", "Running Balance"]);
    
    // Starting Balance row (if filtered)
    if (!empty($start_date) && $starting_balance != 0) {
        $bal_type = $starting_balance > 0 ? " (Receivable)" : " (Payable)";
        fputcsv($output, [
            $start_date, 
            "Previous Balance", 
            $starting_balance > 0 ? number_format($starting_balance, 2) : "0.00", 
            $starting_balance < 0 ? number_format(abs($starting_balance), 2) : "0.00",
            number_format(abs($starting_balance), 2) . $bal_type
        ]);
    }
    
    // Transaction rows
    foreach ($transactions_asc as $tx) {
        $gave = $tx['type'] === 'gave' ? number_format($tx['amount'], 2) : "0.00";
        $got = $tx['type'] === 'got' ? number_format($tx['amount'], 2) : "0.00";
        $bal_type = $tx['running_balance'] > 0 ? " (Receivable)" : ($tx['running_balance'] < 0 ? " (Payable)" : " (Settled)");
        
        fputcsv($output, [
            date('Y-m-d', strtotime($tx['transaction_date'])),
            $tx['description'] ?: ($tx['type'] === 'gave' ? 'Credit' : 'Payment'),
            $gave,
            $got,
            number_format(abs($tx['running_balance']), 2) . $bal_type
        ]);
    }
    
    // Net summary
    fputcsv($output, []);
    $net_type = $final_balance > 0 ? "Receivable" : ($final_balance < 0 ? "Payable" : "Settled");
    fputcsv($output, ["Net Balance Status:", $net_type, "", "", number_format(abs($final_balance), 2)]);
    
    fclose($output);
    exit;
}

// Handle Print view (HTML layout optimized for printing)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Ledger Report - <?php echo htmlspecialchars($customer['name']); ?></title>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            padding: 40px;
            margin: 0;
            background: #fff;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #6366f1;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .meta-item strong {
            color: #64748b;
        }
        .table-ledger {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 35px;
        }
        .table-ledger th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 10px 12px;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid #cbd5e1;
        }
        .table-ledger td {
            padding: 10px 12px;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-ledger tr:last-child td {
            border-bottom: none;
        }
        .gave-val {
            color: #10b981;
            font-weight: 500;
        }
        .got-val {
            color: #ef4444;
            font-weight: 500;
        }
        .summary-card {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        .summary-title {
            font-weight: 600;
            font-size: 14px;
            color: #475569;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 22px;
            font-weight: 700;
        }
        .receivable {
            color: #10b981;
        }
        .payable {
            color: #ef4444;
        }
        .no-print-btn {
            background: #6366f1;
            color: white;
            border: none;
            padding: 10px 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            margin-bottom: 20px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Printable Trigger Button for user convenience -->
    <button onclick="window.print()" class="no-print-btn">Print Statement</button>

    <div class="header">
        <div>
            <div class="logo">UdharDesk Statement</div>
            <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Ledger book generated on <?php echo date('d M Y, h:i A'); ?></div>
        </div>
        <div style="text-align: right;">
            <div style="font-weight: 700; font-size: 16px;"><?php echo htmlspecialchars($_SESSION['business_name']); ?></div>
            <div style="font-size: 12px; color: #64748b;">Merchant ID: #<?php echo $user_id; ?></div>
        </div>
    </div>

    <div class="meta-grid">
        <div>
            <div class="meta-item"><strong>Customer:</strong> <?php echo htmlspecialchars($customer['name']); ?></div>
            <div class="meta-item"><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?></div>
            <?php if (!empty($customer['email'])): ?>
                <div class="meta-item"><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></div>
            <?php endif; ?>
        </div>
        <div style="text-align: right;">
            <?php if (!empty($start_date) || !empty($end_date)): ?>
                <div class="meta-item"><strong>Period:</strong> <?php echo ($start_date ?: 'Start') . ' to ' . ($end_date ?: 'End'); ?></div>
            <?php endif; ?>
            <div class="meta-item"><strong>Total Records:</strong> <?php echo count($transactions); ?> entries</div>
        </div>
    </div>

    <table class="table-ledger">
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th style="text-align: right;">You Gave (Credit)</th>
                <th style="text-align: right;">You Got (Debit)</th>
                <th style="text-align: right;">Running Balance</th>
            </tr>
        </thead>
        <tbody>
            <!-- Starting Balance (if date filter is active) -->
            <?php if (!empty($start_date) && $starting_balance != 0): ?>
                <tr>
                    <td><?php echo date('d M Y', strtotime($start_date)); ?></td>
                    <td style="font-style: italic; color: #64748b;">Previous Balance Carryover</td>
                    <td style="text-align: right;" class="<?php echo $starting_balance > 0 ? 'gave-val' : ''; ?>">
                        <?php echo $starting_balance > 0 ? '₹' . number_format($starting_balance, 2) : '--'; ?>
                    </td>
                    <td style="text-align: right;" class="<?php echo $starting_balance < 0 ? 'got-val' : ''; ?>">
                        <?php echo $starting_balance < 0 ? '₹' . number_format(abs($starting_balance), 2) : '--'; ?>
                    </td>
                    <td style="text-align: right; font-weight: 600;">
                        ₹<?php echo number_format(abs($starting_balance), 2); ?>
                        <span style="font-size: 10px; font-weight: 500; color: #64748b;">
                            <?php echo $starting_balance > 0 ? '(Rec)' : '(Pay)'; ?>
                        </span>
                    </td>
                </tr>
            <?php endif; ?>

            <?php if (empty($transactions_asc)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 30px;">No transaction history found for this period.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions_asc as $tx): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($tx['transaction_date'])); ?></td>
                        <td><?php echo htmlspecialchars($tx['description'] ?: ($tx['type'] === 'gave' ? 'Credit Given' : 'Payment Received')); ?></td>
                        <td style="text-align: right;" class="gave-val">
                            <?php echo $tx['type'] === 'gave' ? '₹' . number_format($tx['amount'], 2) : '--'; ?>
                        </td>
                        <td style="text-align: right;" class="got-val">
                            <?php echo $tx['type'] === 'got' ? '₹' . number_format($tx['amount'], 2) : '--'; ?>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            ₹<?php echo number_format(abs($tx['running_balance']), 2); ?>
                            <span style="font-size: 10px; font-weight: 500; color: #64748b;">
                                <?php echo $tx['running_balance'] > 0 ? '(Rec)' : ($tx['running_balance'] < 0 ? '(Pay)' : ''); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="summary-card">
        <div class="summary-title">Statement Summary</div>
        <div style="text-align: right;">
            <span style="font-size: 13px; color: #64748b; display: block; margin-bottom: 2px;">
                <?php 
                if ($final_balance > 0) {
                    echo "Outstanding Balance to Collect";
                } elseif ($final_balance < 0) {
                    echo "Advance Balance to Pay/Deduct";
                } else {
                    echo "Accounts Status";
                }
                ?>
            </span>
            <div class="summary-value <?php echo $final_balance >= 0 ? 'receivable' : 'payable'; ?>">
                ₹<?php echo number_format(abs($final_balance), 2); ?>
                <span style="font-size: 14px; font-weight: 600;">
                    <?php echo $final_balance > 0 ? 'Receivable' : ($final_balance < 0 ? 'Payable' : 'Settled'); ?>
                </span>
            </div>
        </div>
    </div>

    <script>
        // Auto trigger browser print UI when page finishes loading
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 300);
        }
    </script>
</body>
</html>
