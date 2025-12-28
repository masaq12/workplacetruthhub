<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$company_id = intval($_GET['company_id'] ?? 0);

if ($company_id === 0) {
    echo json_encode([]);
    exit;
}

$query = "SELECT id, title, rating FROM reviews WHERE company_id = ? AND status = 'approved' ORDER BY created_at DESC LIMIT 50";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $company_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$reviews = [];
while ($row = mysqli_fetch_assoc($result)) {
    $reviews[] = [
        'id' => (int)$row['id'],
        'title' => $row['title'],
        'rating' => number_format($row['rating'], 1)
    ];
}

echo json_encode($reviews);
?>
