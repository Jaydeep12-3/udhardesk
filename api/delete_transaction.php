<?php
// API endpoint: Delete transaction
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

$transaction_id = (int)($data['id'] ?? 0);

if (empty($transaction_id)) {
    echo json_encode(['success' => false, 'message' => 'Transaction ID is required.']);
    exit;
}

try {
    // Verify transaction owner check (transaction must belong to current user)
    $check_stmt = $pdo->prepare("SELECT id FROM transactions WHERE id = ? AND user_id = ?");
    $check_stmt->execute([$transaction_id, $user_id]);
    if (!$check_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Transaction not found or access denied.']);
        exit;
    }

    // Delete transaction
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$transaction_id, $user_id]);

    echo json_encode(['success' => true, 'message' => 'Transaction removed successfully.']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
