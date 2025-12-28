<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

// Search companies
$searchQuery = "
    SELECT c.*, 
           COUNT(r.id) as review_count,
           COALESCE(AVG(r.rating), 0) as avg_rating
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active' 
    AND c.name LIKE ?
    GROUP BY c.id
    ORDER BY c.name ASC
    LIMIT 10
";

$stmt = mysqli_prepare($conn, $searchQuery);
$searchTerm = "%{$query}%";
mysqli_stmt_bind_param($stmt, "s", $searchTerm);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$companies = [];
while ($row = mysqli_fetch_assoc($result)) {
    $companies[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'slug' => $row['slug'],
        'industry' => $row['industry'],
        'review_count' => (int)$row['review_count'],
        'avg_rating' => number_format($row['avg_rating'], 1)
    ];
}

echo json_encode($companies);
?>
