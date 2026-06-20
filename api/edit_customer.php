<?php
// API endpoint: Edit customer details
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
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? NULL);

if (empty($customer_id) || empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Customer name, phone, and ID are required.']);
    exit;
}

try {
    // Verify ownership of the customer record
    $check_stmt = $pdo->prepare("SELECT id FROM customers WHERE id = ? AND user_id = ?");
    $check_stmt->execute([$customer_id, $user_id]);
    if (!$check_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized operation or customer not found.']);
        exit;
    }

    // Update customer record
    $stmt = $pdo->prepare("UPDATE customers SET name = ?, phone = ?, email = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$name, $phone, $email, $customer_id, $user_id]);

    echo json_encode(['success' => true, 'message' => 'Customer profile updated.']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
