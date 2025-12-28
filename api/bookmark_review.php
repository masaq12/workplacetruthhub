<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$action = $_POST['action'] ?? '';
$review_id = intval($_POST['review_id'] ?? 0);
$user_id = getUserId();

if ($review_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid review ID']);
    exit;
}

if ($action === 'toggle') {
    // Check if already bookmarked
    $stmt = mysqli_prepare($conn, "SELECT id FROM bookmarked_reviews WHERE user_id = ? AND review_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $review_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Remove bookmark
        $stmt = mysqli_prepare($conn, "DELETE FROM bookmarked_reviews WHERE user_id = ? AND review_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $review_id);
        mysqli_stmt_execute($stmt);
        
        echo json_encode(['success' => true, 'bookmarked' => false, 'message' => 'Bookmark removed']);
    } else {
        // Add bookmark
        $stmt = mysqli_prepare($conn, "INSERT INTO bookmarked_reviews (user_id, review_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $review_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'bookmarked' => true, 'message' => 'Review bookmarked']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error bookmarking review']);
        }
    }
} elseif ($action === 'check') {
    // Check if bookmarked
    $stmt = mysqli_prepare($conn, "SELECT id FROM bookmarked_reviews WHERE user_id = ? AND review_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $review_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    echo json_encode(['success' => true, 'bookmarked' => mysqli_num_rows($result) > 0]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
