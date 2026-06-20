<?php
// API endpoint: Add customer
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

$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? NULL);

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Customer name and phone number are required.']);
    exit;
}

try {
    // Insert new customer record
    $stmt = $pdo->prepare("INSERT INTO customers (user_id, name, phone, email) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $phone, $email]);

    echo json_encode([
        'success' => true, 
        'message' => 'Customer added successfully.',
        'customer_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
