<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add comments']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$review_id = intval($_POST['review_id'] ?? 0);
$comment_text = trim($_POST['comment_text'] ?? '');
$sentiment = sanitize($_POST['sentiment'] ?? 'neutral');

if ($review_id === 0 || empty($comment_text)) {
    echo json_encode(['success' => false, 'message' => 'Review ID and comment text are required']);
    exit;
}

if (!in_array($sentiment, ['happy', 'sad', 'neutral'])) {
    $sentiment = 'neutral';
}

$user_id = getUserId();

// Insert comment
$stmt = mysqli_prepare($conn, "INSERT INTO user_comments (review_id, user_id, comment_text, sentiment) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iiss", $review_id, $user_id, $comment_text, $sentiment);

if (mysqli_stmt_execute($stmt)) {
    $comment_id = mysqli_insert_id($conn);
    
    // Get user name
    $userName = getUserName();
    
    logActivity('Comment Added', "User comment on review #{$review_id}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Comment added successfully',
        'comment' => [
            'id' => $comment_id,
            'author_name' => $userName,
            'comment_text' => $comment_text,
            'sentiment' => $sentiment,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error adding comment: ' . mysqli_error($conn)]);
}
?>
