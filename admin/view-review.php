<?php
require_once '../includes/config.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "
    SELECT r.*, c.name as company_name, c.slug as company_slug
    FROM reviews r
    JOIN companies c ON r.company_id = c.id
    WHERE r.id = $id
";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    echo "<p>Review not found.</p>";
    exit;
}

$review = mysqli_fetch_assoc($result);

// Get comments
$comments = mysqli_query($conn, "SELECT * FROM comments WHERE review_id = $id ORDER BY created_at ASC");
?>

<div class="review-card" style="margin: 0;">
    <div class="review-header">
        <div class="review-author">
            <div class="author-avatar">
                <?php echo strtoupper(substr($review['author_name'] ?: 'A', 0, 1)); ?>
            </div>
            <div class="author-info">
                <h4><?php echo htmlspecialchars($review['author_name'] ?: 'Anonymous'); ?></h4>
                <div class="author-meta">
                    <?php if ($review['job_title']): ?>
                        <span><?php echo htmlspecialchars($review['job_title']); ?></span>
                        <span>•</span>
                    <?php endif; ?>
                    <?php if ($review['employment_status']): ?>
                        <span><?php echo ucfirst($review['employment_status']); ?> Employee</span>
                        <span>•</span>
                    <?php endif; ?>
                    <span><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                </div>
            </div>
        </div>
        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.5rem;">
            <?php echo renderStars($review['rating'], 'medium'); ?>
            <?php echo getSentimentBadge($review['sentiment']); ?>
        </div>
    </div>

    <div style="margin-bottom: 1rem;">
        <strong>Company:</strong>
        <a href="../company.php?slug=<?php echo $review['company_slug']; ?>" target="_blank" style="color: var(--primary-color);">
            <?php echo htmlspecialchars($review['company_name']); ?>
        </a>
    </div>

    <h3 class="review-title"><?php echo htmlspecialchars($review['title']); ?></h3>
    
    <div class="review-body">
        <?php echo nl2br(htmlspecialchars($review['body'])); ?>
    </div>

    <?php if ($review['pros'] || $review['cons']): ?>
        <div class="pros-cons">
            <?php if ($review['pros']): ?>
                <div class="pros-section">
                    <h5>✓ Pros</h5>
                    <p><?php echo nl2br(htmlspecialchars($review['pros'])); ?></p>
                </div>
            <?php endif; ?>
            <?php if ($review['cons']): ?>
                <div class="cons-section">
                    <h5>✗ Cons</h5>
                    <p><?php echo nl2br(htmlspecialchars($review['cons'])); ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div>
                <strong>Status:</strong>
                <span class="sentiment-badge" style="background-color: <?php 
                    echo $review['status'] === 'approved' ? '#10b981' : 
                         ($review['status'] === 'pending' ? '#f59e0b' : '#ef4444'); 
                ?>;">
                    <?php echo ucfirst($review['status']); ?>
                </span>
            </div>
            <div>
                <strong>Verified:</strong> <?php echo $review['is_verified'] ? '✓ Yes' : '✗ No'; ?>
            </div>
            <div>
                <strong>Demo:</strong> <?php echo $review['is_demo'] ? '✓ Yes' : '✗ No'; ?>
            </div>
        </div>
    </div>

    <?php if (mysqli_num_rows($comments) > 0): ?>
        <div class="comments-section" style="display: block;">
            <h4 style="margin-bottom: 1rem;"><?php echo mysqli_num_rows($comments); ?> Comment(s)</h4>
            <div class="comments-list" style="display: block;">
                <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                    <div class="comment-item">
                        <div class="comment-header">
                            <span class="comment-author"><?php echo htmlspecialchars($comment['author_name'] ?: 'Anonymous'); ?></span>
                            <div class="comment-meta">
                                <?php echo getSentimentBadge($comment['sentiment']); ?>
                                <span><?php echo date('M d, Y', strtotime($comment['created_at'])); ?></span>
                                <?php if ($comment['is_demo']): ?>
                                    <span class="demo-badge">Demo</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
