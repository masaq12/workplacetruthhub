<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$action = $_POST['action'] ?? '';
$company_id = intval($_POST['company_id'] ?? 0);
$user_id = getUserId();

if ($company_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid company ID']);
    exit;
}

if ($action === 'toggle') {
    // Check if already favorited
    $stmt = mysqli_prepare($conn, "SELECT id FROM favorite_companies WHERE user_id = ? AND company_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $company_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Remove favorite
        $stmt = mysqli_prepare($conn, "DELETE FROM favorite_companies WHERE user_id = ? AND company_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $company_id);
        mysqli_stmt_execute($stmt);
        
        echo json_encode(['success' => true, 'favorited' => false, 'message' => 'Removed from favorites']);
    } else {
        // Add favorite
        $stmt = mysqli_prepare($conn, "INSERT INTO favorite_companies (user_id, company_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $company_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'favorited' => true, 'message' => 'Added to favorites']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding to favorites']);
        }
    }
} elseif ($action === 'check') {
    // Check if favorited
    $stmt = mysqli_prepare($conn, "SELECT id FROM favorite_companies WHERE user_id = ? AND company_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $company_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    echo json_encode(['success' => true, 'favorited' => mysqli_num_rows($result) > 0]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
