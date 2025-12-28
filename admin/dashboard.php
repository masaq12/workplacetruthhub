<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Admin Dashboard";

// Get statistics
$statsQuery = "
    SELECT 
        (SELECT COUNT(*) FROM companies WHERE status = 'active') as total_companies,
        (SELECT COUNT(*) FROM reviews WHERE status = 'approved') as total_reviews,
        (SELECT COUNT(*) FROM reviews WHERE status = 'pending') as pending_reviews,
        (SELECT COUNT(*) FROM comments) as total_comments,
        (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE status = 'approved') as avg_rating
";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $statsQuery));

// Get recent reviews (last 10 only)
$recentReviews = mysqli_query($conn, "
    SELECT r.*, c.name as company_name, c.slug as company_slug
    FROM reviews r
    JOIN companies c ON r.company_id = c.id
    ORDER BY r.created_at DESC
    LIMIT 10
");

// Get recent activities (last 10 only)
$recentActivities = mysqli_query($conn, "
    SELECT * FROM activity_logs 
    ORDER BY created_at DESC 
    LIMIT 10
");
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
            <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
            <li><a href="companies.php">🏢 Companies</a></li>
            <li><a href="reviews.php">⭐ Reviews</a></li>
            <li><a href="comments.php">💬 Comments</a></li>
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
            <h1>Dashboard</h1>
            <div style="color: #5f6368;">
                Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
            <div style="background: linear-gradient(135deg, #0caa41, #0a8a35); color: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Companies</div>
                <div style="font-size: 2.5rem; font-weight: 700;"><?php echo number_format($stats['total_companies']); ?></div>
            </div>
            
            <div style="background: linear-gradient(135deg, #1861bf, #144fa3); color: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Reviews</div>
                <div style="font-size: 2.5rem; font-weight: 700;"><?php echo number_format($stats['total_reviews']); ?></div>
            </div>
            
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Pending Reviews</div>
                <div style="font-size: 2.5rem; font-weight: 700;"><?php echo number_format($stats['pending_reviews']); ?></div>
            </div>
            
            <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Average Rating</div>
                <div style="font-size: 2.5rem; font-weight: 700;"><?php echo number_format($stats['avg_rating'], 1); ?> ★</div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Recent Reviews -->
            <div class="admin-card">
                <h2 style="margin-bottom: 1.5rem;">Recent Reviews</h2>
                
                <?php if (mysqli_num_rows($recentReviews) === 0): ?>
                    <p style="color: #9ca3af; text-align: center; padding: 2rem;">No reviews yet</p>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php while ($review = mysqli_fetch_assoc($recentReviews)): ?>
                            <div style="padding: 1rem; background: #f9fafb; border-radius: 8px; border-left: 4px solid <?php echo getSentimentColor($review['sentiment']); ?>;">
                                <div style="display: flex; justify-content: between; align-items: start; gap: 1rem;">
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                            <?php echo htmlspecialchars($review['title']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <a href="<?php echo SITE_URL; ?>/company.php?slug=<?php echo $review['company_slug']; ?>" style="color: #0caa41; text-decoration: none;">
                                                <?php echo htmlspecialchars($review['company_name']); ?>
                                            </a>
                                            • <?php echo getStarRating($review['rating'], 'small'); ?>
                                            • <?php echo timeAgo($review['created_at']); ?>
                                        </div>
                                    </div>
                                    <?php echo getSentimentBadge($review['sentiment']); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="reviews.php" class="btn btn-outline">View All Reviews →</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Recent Activity -->
            <div class="admin-card">
                <h2 style="margin-bottom: 1.5rem;">Recent Activity</h2>
                
                <?php if (mysqli_num_rows($recentActivities) === 0): ?>
                    <p style="color: #9ca3af; text-align: center; padding: 2rem;">No activity yet</p>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php while ($activity = mysqli_fetch_assoc($recentActivities)): ?>
                            <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div>
                                        <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                            <?php echo htmlspecialchars($activity['action']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo htmlspecialchars($activity['user']); ?>
                                            <?php if ($activity['details']): ?>
                                                • <?php echo htmlspecialchars($activity['details']); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="font-size: 0.75rem; color: #9ca3af; white-space: nowrap;">
                                        <?php echo timeAgo($activity['created_at']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="activity_logs.php" class="btn btn-outline">View All Activity →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-card" style="margin-top: 2rem;">
            <h2 style="margin-bottom: 1.5rem;">Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <a href="companies.php?action=add" class="btn btn-primary">
                    ➕ Add Company
                </a>
                <a href="bulk_reviews.php" class="btn btn-secondary">
                    📤 Import Reviews
                </a>
                <a href="bulk_comments.php" class="btn btn-secondary">
                    💬 Generate Comments
                </a>
                <a href="reviews.php?status=pending" class="btn btn-outline" style="border-color: #f59e0b; color: #f59e0b;">
                    ⏳ Review Pending (<?php echo $stats['pending_reviews']; ?>)
                </a>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
