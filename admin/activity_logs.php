<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Activity Logs";

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Get logs
$logsQuery = "
    SELECT * FROM activity_logs 
    ORDER BY created_at DESC 
    LIMIT " . ITEMS_PER_PAGE . " OFFSET {$offset}
";
$logs = mysqli_query($conn, $logsQuery);

// Get count
$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM activity_logs"))['total'];
$totalPages = ceil($count / ITEMS_PER_PAGE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Work Place Truth</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <div class="admin-sidebar">
        <h2 style="color: #0caa41;">⭐ Work Place Truth</h2>
        <ul class="admin-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="companies.php">🏢 Companies</a></li>
            <li><a href="reviews.php">⭐ Reviews</a></li>
            <li><a href="comments.php">💬 Comments</a></li>
            <li><a href="bulk_reviews.php">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php">📤 Bulk Comments</a></li>
            <li><a href="analytics.php">📈 Analytics</a></li>
            <li><a href="activity_logs.php" class="active">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Activity Logs</h1>
            <div style="color: #5f6368;">
                Total: <?php echo number_format($count); ?> activities
            </div>
        </div>
        
        <div class="admin-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>User</th>
                            <th>Details</th>
                            <th>IP Address</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($log = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($log['action']); ?></strong></td>
                                <td>
                                    <span class="badge" style="background: <?php echo $log['user'] === 'Admin' ? '#0caa41' : '#6b7280'; ?>; color: white;">
                                        <?php echo htmlspecialchars($log['user']); ?>
                                    </span>
                                </td>
                                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                    <?php echo htmlspecialchars($log['details']); ?>
                                </td>
                                <td style="font-family: monospace; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($log['ip_address']); ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">← Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
