<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <ul class="admin-nav">
        <li>
            <a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                📊 Dashboard
            </a>
        </li>
        <li>
            <a href="companies.php" class="<?php echo $current_page === 'companies.php' ? 'active' : ''; ?>">
                🏢 Companies
            </a>
        </li>
        <li>
            <a href="reviews.php" class="<?php echo $current_page === 'reviews.php' ? 'active' : ''; ?>">
                ⭐ Reviews
            </a>
        </li>
        <li>
            <a href="comments.php" class="<?php echo $current_page === 'comments.php' ? 'active' : ''; ?>">
                💬 Comments
            </a>
        </li>
        <li>
            <a href="bulk-reviews.php" class="<?php echo $current_page === 'bulk-reviews.php' ? 'active' : ''; ?>">
                📁 Bulk Reviews
            </a>
        </li>
        <li>
            <a href="bulk-comments.php" class="<?php echo $current_page === 'bulk-comments.php' ? 'active' : ''; ?>">
                📝 Bulk Comments
            </a>
        </li>
        <li>
            <a href="activity-logs.php" class="<?php echo $current_page === 'activity-logs.php' ? 'active' : ''; ?>">
                📋 Activity Logs
            </a>
        </li>
    </ul>
</aside>
