<?php
// API endpoint: Simulate sending reminder alerts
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
$message = trim($data['message'] ?? '');

if (empty($customer_id) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Customer ID and reminder message are required.']);
    exit;
}

try {
    // Verify customer owner check
    $cust_stmt = $pdo->prepare("SELECT id, name, phone FROM customers WHERE id = ? AND user_id = ?");
    $cust_stmt->execute([$customer_id, $user_id]);
    $customer = $cust_stmt->fetch();
    
    if (!$customer) {
        echo json_encode(['success' => false, 'message' => 'Customer record not found or access denied.']);
        exit;
    }

    // Simulate API delivery processing latency (1.0 second sleep)
    usleep(1000000);

    // In a real application, you might integrate an SMS Gateway (e.g. Twilio) 
    // or an Email dispatch service (e.g. SendGrid) here.
    // We log the reminder event to a file or simply return success.
    
    echo json_encode([
        'success' => true,
        'message' => 'Payment reminder successfully dispatched to ' . $customer['name'] . ' (' . $customer['phone'] . ').'
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
