<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? sanitize($conn, $_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode(['companies' => []]);
    exit;
}

$sql = "
    SELECT 
        c.id,
        c.name,
        c.slug,
        c.logo,
        COUNT(DISTINCT r.id) as review_count,
        AVG(r.rating) as avg_rating
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active' AND c.name LIKE '%$query%'
    GROUP BY c.id
    ORDER BY review_count DESC, name ASC
    LIMIT 10
";

$result = mysqli_query($conn, $sql);
$companies = [];

while ($row = mysqli_fetch_assoc($result)) {
    $companies[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'slug' => $row['slug'],
        'logo' => $row['logo'],
        'review_count' => $row['review_count'],
        'avg_rating' => $row['avg_rating'] ? number_format($row['avg_rating'], 1) : null
    ];
}

echo json_encode(['companies' => $companies]);
?>
