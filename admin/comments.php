<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Manage Comments";
$message = '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id'] ?? 0);
    
    if ($_POST['action'] === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM comments WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Comment deleted';
            logActivity('Comment Deleted', "Comment ID: {$id}");
        }
    }
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Get comments
$commentsQuery = "
    SELECT c.*, r.title as review_title, r.company_id, comp.name as company_name, comp.slug as company_slug
    FROM comments c
    JOIN reviews r ON c.review_id = r.id
    JOIN companies comp ON r.company_id = comp.id
    ORDER BY c.created_at DESC
    LIMIT " . ITEMS_PER_PAGE . " OFFSET {$offset}
";
$comments = mysqli_query($conn, $commentsQuery);

// Get count
$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM comments"))['total'];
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
            <li><a href="comments.php" class="active">💬 Comments</a></li>
            <li><a href="bulk_reviews.php">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php">📤 Bulk Comments</a></li>
            <li><a href="analytics.php">📈 Analytics</a></li>
            <li><a href="activity_logs.php">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Manage Comments</h1>
            <div style="color: #5f6368;">
                Total: <?php echo number_format($count); ?> comments
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="admin-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Comment</th>
                            <th>Review</th>
                            <th>Company</th>
                            <th>Sentiment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                            <tr>
                                <td>
                                    <div style="margin-bottom: 0.5rem;">
                                        <?php echo htmlspecialchars($comment['comment_text']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: #9ca3af;">
                                        By: <?php echo htmlspecialchars($comment['author_name']); ?>
                                        <?php if ($comment['is_demo']): ?>
                                            <span class="badge badge-demo" style="font-size: 0.75rem; margin-left: 0.5rem;">Demo</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo htmlspecialchars($comment['review_title']); ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/company.php?slug=<?php echo $comment['company_slug']; ?>" style="color: #0caa41; text-decoration: none;">
                                        <?php echo htmlspecialchars($comment['company_name']); ?>
                                    </a>
                                </td>
                                <td><?php echo getSentimentBadge($comment['sentiment']); ?></td>
                                <td style="white-space: nowrap;"><?php echo timeAgo($comment['created_at']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;" onsubmit="return confirmDelete('Delete this comment?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $comment['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                            🗑️ Delete
                                        </button>
                                    </form>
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
