<?php
// API endpoint: Delete customer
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

$customer_id = (int)($data['id'] ?? 0);

if (empty($customer_id)) {
    echo json_encode(['success' => false, 'message' => 'Customer ID is required.']);
    exit;
}

try {
    // Verify ownership of the customer record
    $check_stmt = $pdo->prepare("SELECT id FROM customers WHERE id = ? AND user_id = ?");
    $check_stmt->execute([$customer_id, $user_id]);
    if (!$check_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Customer record not found or access denied.']);
        exit;
    }

    // Delete customer (Cascades to transactions automatically via schema configuration)
    $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ? AND user_id = ?");
    $stmt->execute([$customer_id, $user_id]);

    echo json_encode(['success' => true, 'message' => 'Customer and all associated ledger records deleted.']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
