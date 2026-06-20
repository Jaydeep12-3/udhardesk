<?php
// API endpoint: Add customer review
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data payload.']);
    exit;
}

$name = trim($data['name'] ?? '');
$rating = (int)($data['rating'] ?? 0);
$comment = trim($data['comment'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Please enter your name.']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Please select a rating between 1 and 5 stars.']);
    exit;
}

if (empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Please write a review comment.']);
    exit;
}

// Limit name length to fit UI
if (strlen($name) > 100) {
    $name = substr($name, 0, 97) . '...';
}

try {
    // Insert new review record
    $stmt = $pdo->prepare("INSERT INTO reviews (name, rating, comment) VALUES (?, ?, ?)");
    $stmt->execute([$name, $rating, $comment]);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your review has been submitted successfully.'
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
