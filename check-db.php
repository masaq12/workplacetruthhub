<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$tables = ['users', 'favorite_companies', 'bookmarked_reviews', 'user_comments', 'companies', 'reviews', 'comments'];
$found = [];

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        $found[] = $table;
    }
}

echo json_encode([
    'success' => count($found) > 0,
    'tables' => $found,
    'error' => count($found) === 0 ? 'No tables found' : null
]);
?>
