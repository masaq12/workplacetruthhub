<?php
require_once '../includes/config.php';
requireAdmin();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 50;
$offset = ($page - 1) * $perPage;

// Get total count
$countResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM activity_logs");
$totalLogs = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalLogs / $perPage);

// Get logs
$logs = mysqli_query($conn, "
    SELECT l.*, u.username
    FROM activity_logs l
    LEFT JOIN admin_users u ON l.admin_id = u.id
    ORDER BY l.created_at DESC
    LIMIT $perPage OFFSET $offset
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Work Place Truth Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div style="display: grid; grid-template-columns: 250px 1fr;">
        <?php include 'includes/sidebar.php'; ?>

        <div class="admin-content">
            <h1 style="margin-bottom: 2rem;">Activity Logs</h1>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>IP Address</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($log = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td><?php echo $log['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($log['username'] ?: 'System'); ?></strong>
                                </td>
                                <td>
                                    <span class="sentiment-badge" style="background-color: <?php 
                                        $color = '#6b7280';
                                        if (strpos($log['action'], 'add') !== false || strpos($log['action'], 'create') !== false) {
                                            $color = '#10b981';
                                        } elseif (strpos($log['action'], 'delete') !== false) {
                                            $color = '#ef4444';
                                        } elseif (strpos($log['action'], 'approve') !== false) {
                                            $color = '#0caa41';
                                        } elseif (strpos($log['action'], 'reject') !== false) {
                                            $color = '#f59e0b';
                                        }
                                        echo $color;
                                    ?>;">
                                        <?php echo htmlspecialchars($log['action']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($log['details']): ?>
                                        <?php echo htmlspecialchars(substr($log['details'], 0, 100)); ?>
                                        <?php echo strlen($log['details']) > 100 ? '...' : ''; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?php echo htmlspecialchars($log['ip_address']); ?></code>
                                </td>
                                <td>
                                    <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                                    <br>
                                    <small class="text-muted"><?php echo timeAgo($log['created_at']); ?></small>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination" style="margin-top: 2rem;">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">« Previous</a>
                    <?php endif; ?>
                    
                    <?php 
                    $start = max(1, $page - 5);
                    $end = min($totalPages, $page + 5);
                    
                    for ($i = $start; $i <= $end; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 2rem; padding: 1rem; background: var(--bg-light); border-radius: 8px;">
                <strong>Total Logs:</strong> <?php echo number_format($totalLogs); ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
