<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$pageTitle = "My Bookmarked Reviews";
$user_id = getUserId();

// Get user's bookmarked reviews
$bookmarksQuery = "
    SELECT r.*, c.name as company_name, c.slug as company_slug, br.created_at as bookmarked_at
    FROM bookmarked_reviews br
    JOIN reviews r ON br.review_id = r.id
    JOIN companies c ON r.company_id = c.id
    WHERE br.user_id = {$user_id} AND r.status = 'approved'
    ORDER BY br.created_at DESC
";
$bookmarks = mysqli_query($conn, $bookmarksQuery);
$bookmarkCount = mysqli_num_rows($bookmarks);

include 'includes/header.php';
?>

<div class="container">
    <div style="margin: 2rem 0;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔖 My Bookmarked Reviews</h1>
        <p style="color: #5f6368; font-size: 1.125rem;">
            You have <?php echo $bookmarkCount; ?> bookmarked review<?php echo $bookmarkCount !== 1 ? 's' : ''; ?>
        </p>
    </div>
    
    <?php if ($bookmarkCount === 0): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px;">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" style="margin: 0 auto 1rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
            <h2 style="color: #5f6368; margin-bottom: 1rem;">No bookmarks yet</h2>
            <p style="color: #9ca3af; margin-bottom: 2rem;">
                Bookmark reviews to save them for later reading!
            </p>
            <a href="companies.php" class="btn btn-primary">Browse Companies</a>
        </div>
    <?php else: ?>
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <?php while ($review = mysqli_fetch_assoc($bookmarks)): ?>
                <div class="review-card" style="border-bottom: 1px solid #e5e7eb; padding: 2rem 0;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <a href="company.php?slug=<?php echo $review['company_slug']; ?>" style="color: #0caa41; font-weight: 600; text-decoration: none; font-size: 0.875rem;">
                                <?php echo htmlspecialchars($review['company_name']); ?> →
                            </a>
                            <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem;">
                                Bookmarked <?php echo timeAgo($review['bookmarked_at']); ?>
                            </div>
                        </div>
                        <button onclick="removeBookmark(<?php echo $review['id']; ?>, this)" class="btn btn-outline" style="padding: 0.5rem 1rem; border-color: #ef4444; color: #ef4444;">
                            🔖 Remove
                        </button>
                    </div>
                    
                    <div class="review-header">
                        <div class="review-rating">
                            <div style="font-size: 1.5rem; font-weight: 700; color: #0caa41;">
                                <?php echo number_format($review['rating'], 1); ?>
                            </div>
                            <div>
                                <?php echo getStarRating($review['rating']); ?>
                            </div>
                        </div>
                        <div class="review-meta">
                            <?php echo getSentimentBadge($review['sentiment']); ?>
                            <?php if ($review['is_verified']): ?>
                                <span class="badge badge-verified">✓ Verified Employee</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <h3 class="review-title"><?php echo htmlspecialchars($review['title']); ?></h3>
                    
                    <div class="review-body">
                        <?php echo nl2br(htmlspecialchars(substr($review['body'], 0, 300))); ?>
                        <?php if (strlen($review['body']) > 300): ?>
                            <span style="color: #9ca3af;">...</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($review['pros'] || $review['cons']): ?>
                        <div class="review-pros-cons" style="margin-top: 1rem;">
                            <?php if ($review['pros']): ?>
                                <div class="pros">
                                    <h4>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                        </svg>
                                        Pros
                                    </h4>
                                    <p><?php echo nl2br(htmlspecialchars($review['pros'])); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($review['cons']): ?>
                                <div class="cons">
                                    <h4>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                                        </svg>
                                        Cons
                                    </h4>
                                    <p><?php echo nl2br(htmlspecialchars($review['cons'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="review-footer" style="margin-top: 1rem;">
                        <div class="review-author">
                            <span style="font-weight: 600;"><?php echo htmlspecialchars($review['author_name']); ?></span>
                            <?php if ($review['job_title']): ?>
                                <span>•</span>
                                <span><?php echo htmlspecialchars($review['job_title']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php echo timeAgo($review['created_at']); ?>
                        </div>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <a href="company.php?slug=<?php echo $review['company_slug']; ?>#review-<?php echo $review['id']; ?>" class="btn btn-outline" style="text-decoration: none;">
                            View Full Review
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function removeBookmark(reviewId, button) {
    if (!confirm('Remove this review from your bookmarks?')) {
        return;
    }
    
    fetch('api/bookmark_review.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=toggle&review_id=' + reviewId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            button.closest('.review-card').remove();
            showNotification('Bookmark removed', 'success');
            
            // Reload if no more bookmarks
            if (document.querySelectorAll('.review-card').length === 0) {
                location.reload();
            }
        } else {
            showNotification(data.message || 'Error removing bookmark', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing bookmark', 'error');
    });
}
</script>
