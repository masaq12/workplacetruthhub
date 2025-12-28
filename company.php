<?php
require_once 'includes/config.php';

// Get company slug
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    redirect('companies.php');
}

// Get company details
$companyQuery = "SELECT * FROM companies WHERE slug = ? AND status = 'active'";
$stmt = mysqli_prepare($conn, $companyQuery);
mysqli_stmt_bind_param($stmt, "s", $slug);
mysqli_stmt_execute($stmt);
$company = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$company) {
    redirect('companies.php');
}

$pageTitle = $company['name'];

// Filters
$sentiment = isset($_GET['sentiment']) ? sanitize($_GET['sentiment']) : 'all';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'recent';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Build reviews query
$reviewsWhere = "r.company_id = {$company['id']} AND r.status = 'approved'";
if ($sentiment !== 'all' && in_array($sentiment, ['happy', 'sad', 'neutral'])) {
    $reviewsWhere .= " AND r.sentiment = '$sentiment'";
}

$reviewsOrder = match($sort) {
    'highest' => 'r.rating DESC, r.created_at DESC',
    'lowest' => 'r.rating ASC, r.created_at DESC',
    default => 'r.created_at DESC'
};

// Get reviews
$reviewsQuery = "
    SELECT r.* 
    FROM reviews r
    WHERE {$reviewsWhere}
    ORDER BY {$reviewsOrder}
    LIMIT " . ITEMS_PER_PAGE . " OFFSET {$offset}
";
$reviews = mysqli_query($conn, $reviewsQuery);

// Get review count
$countQuery = "SELECT COUNT(*) as total FROM reviews r WHERE {$reviewsWhere}";
$reviewCount = mysqli_fetch_assoc(mysqli_query($conn, $countQuery))['total'];
$totalPages = ceil($reviewCount / ITEMS_PER_PAGE);

// Get company statistics
$statsQuery = "
    SELECT 
        COUNT(r.id) as total_reviews,
        COALESCE(AVG(r.rating), 0) as avg_rating,
        SUM(CASE WHEN r.rating = 5 THEN 1 ELSE 0 END) as five_star,
        SUM(CASE WHEN r.rating = 4 THEN 1 ELSE 0 END) as four_star,
        SUM(CASE WHEN r.rating = 3 THEN 1 ELSE 0 END) as three_star,
        SUM(CASE WHEN r.rating = 2 THEN 1 ELSE 0 END) as two_star,
        SUM(CASE WHEN r.rating = 1 THEN 1 ELSE 0 END) as one_star,
        SUM(CASE WHEN r.sentiment = 'happy' THEN 1 ELSE 0 END) as happy_count,
        SUM(CASE WHEN r.sentiment = 'sad' THEN 1 ELSE 0 END) as sad_count,
        SUM(CASE WHEN r.sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral_count
    FROM reviews r
    WHERE r.company_id = {$company['id']} AND r.status = 'approved'
";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $statsQuery));

include 'includes/header.php';
?>

<!-- Company Banner -->
<div class="company-banner">
    <div class="company-banner-content">
        <div class="company-banner-logo">
            <?php if ($company['logo'] && file_exists('uploads/logos/' . $company['logo'])): ?>
                <img src="uploads/logos/<?php echo htmlspecialchars($company['logo']); ?>" 
                     alt="<?php echo htmlspecialchars($company['name']); ?>"
                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
            <?php else: ?>
                <?php echo strtoupper(substr($company['name'], 0, 1)); ?>
            <?php endif; ?>
        </div>
        <div>
            <h1><?php echo htmlspecialchars($company['name']); ?></h1>
            <div class="company-banner-meta">
                <span><?php echo htmlspecialchars($company['industry'] ?? 'General'); ?></span>
                <?php if ($company['company_size']): ?>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($company['company_size']); ?> employees</span>
                <?php endif; ?>
                <?php if ($company['website']): ?>
                    <span>•</span>
                    <a href="<?php echo htmlspecialchars($company['website']); ?>" target="_blank" style="color: white;">
                        Visit Website ↗
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div style="margin-left: auto; text-align: center;">
            <div style="font-size: 3rem; font-weight: 700;">
                <?php echo $stats['total_reviews'] > 0 ? number_format($stats['avg_rating'], 1) : 'N/A'; ?>
            </div>
            <div style="font-size: 1.5rem; margin: 0.5rem 0;">
                <?php if ($stats['total_reviews'] > 0): ?>
                    <?php echo getStarRating($stats['avg_rating'], 'large'); ?>
                <?php endif; ?>
            </div>
            <div style="font-size: 1rem; opacity: 0.9;">
                <?php echo number_format($stats['total_reviews']); ?> Reviews
            </div>
            
            <!-- Favorite Company Button -->
            <div style="margin-top: 1.5rem;">
                <?php if (isLoggedIn()): ?>
                    <button onclick="toggleFavorite(<?php echo $company['id']; ?>)" 
                            id="favoriteBtn" 
                            class="btn-favorite">
                        <span id="favoriteIcon">🤍</span>
                        <span id="favoriteText">Favorite</span>
                    </button>
                <?php else: ?>
                    <a href="login.php" class="btn-favorite" style="text-decoration: none;">
                        <span>❤️</span>
                        <span>Login to Favorite</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <?php if ($company['description']): ?>
        <div style="background: white; padding: 2rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h2 style="margin-bottom: 1rem;">About <?php echo htmlspecialchars($company['name']); ?></h2>
            <p style="color: #5f6368; line-height: 1.7;">
                <?php echo nl2br(htmlspecialchars($company['description'])); ?>
            </p>
        </div>
    <?php endif; ?>
    
    <div class="company-page">
        <!-- Sidebar -->
        <aside class="sidebar">
            <!-- Rating Breakdown -->
            <?php if ($stats['total_reviews'] > 0): ?>
                <div class="filter-card">
                    <h3>Rating Breakdown</h3>
                    <?php
                    $ratingData = [
                        5 => $stats['five_star'],
                        4 => $stats['four_star'],
                        3 => $stats['three_star'],
                        2 => $stats['two_star'],
                        1 => $stats['one_star']
                    ];
                    foreach ($ratingData as $rating => $count):
                        $percentage = $stats['total_reviews'] > 0 ? ($count / $stats['total_reviews']) * 100 : 0;
                    ?>
                        <div class="rating-filter">
                            <span><?php echo $rating; ?> ★</span>
                            <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                <div style="height: 100%; background: #fbbf24; width: <?php echo $percentage; ?>%;"></div>
                            </div>
                            <span style="min-width: 40px; text-align: right; font-size: 0.875rem; color: #6b7280;">
                                <?php echo $count; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Sentiment Filter -->
            <div class="filter-card">
                <h3>Filter by Sentiment</h3>
                <div class="filter-option">
                    <input type="radio" id="all" name="sentiment" value="all" <?php echo $sentiment === 'all' ? 'checked' : ''; ?> onchange="filterReviews()">
                    <label for="all">All Reviews (<?php echo number_format($stats['total_reviews']); ?>)</label>
                </div>
                <div class="filter-option">
                    <input type="radio" id="happy" name="sentiment" value="happy" <?php echo $sentiment === 'happy' ? 'checked' : ''; ?> onchange="filterReviews()">
                    <label for="happy">😊 Happy (<?php echo number_format($stats['happy_count']); ?>)</label>
                </div>
                <div class="filter-option">
                    <input type="radio" id="sad" name="sentiment" value="sad" <?php echo $sentiment === 'sad' ? 'checked' : ''; ?> onchange="filterReviews()">
                    <label for="sad">😔 Sad (<?php echo number_format($stats['sad_count']); ?>)</label>
                </div>
                <div class="filter-option">
                    <input type="radio" id="neutral" name="sentiment" value="neutral" <?php echo $sentiment === 'neutral' ? 'checked' : ''; ?> onchange="filterReviews()">
                    <label for="neutral">😐 Neutral (<?php echo number_format($stats['neutral_count']); ?>)</label>
                </div>
            </div>
        </aside>
        
        <!-- Reviews Section -->
        <section class="reviews-section">
            <div class="reviews-header">
                <h2>Employee Reviews (<?php echo number_format($reviewCount); ?>)</h2>
                <select id="sortReviews" class="sort-dropdown" onchange="filterReviews()">
                    <option value="recent" <?php echo $sort === 'recent' ? 'selected' : ''; ?>>Most Recent</option>
                    <option value="highest" <?php echo $sort === 'highest' ? 'selected' : ''; ?>>Highest Rating</option>
                    <option value="lowest" <?php echo $sort === 'lowest' ? 'selected' : ''; ?>>Lowest Rating</option>
                </select>
            </div>
            
            <?php if ($reviewCount === 0): ?>
                <div style="text-align: center; padding: 3rem; color: #9ca3af;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="margin: 0 auto 1rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p style="font-size: 1.125rem;">No reviews found matching your filters.</p>
                </div>
            <?php else: ?>
                <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
                    <div class="review-card">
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
                                <?php if ($review['is_demo']): ?>
                                    <span class="badge badge-demo">Demo Review</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <h3 class="review-title"><?php echo htmlspecialchars($review['title']); ?></h3>
                        
                        <div class="review-body <?php echo strlen($review['body']) > 500 ? 'collapsed' : ''; ?>">
                            <?php echo nl2br(htmlspecialchars($review['body'])); ?>
                        </div>
                        <?php if (strlen($review['body']) > 500): ?>
                            <span class="read-more" onclick="toggleReadMore(this)">Read more</span>
                        <?php endif; ?>
                        
                        <?php if ($review['pros'] || $review['cons']): ?>
                            <div class="review-pros-cons">
                                <?php if ($review['pros']): ?>
                                    <div class="pros">
                                        <h4>
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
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
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                                            </svg>
                                            Cons
                                        </h4>
                                        <p><?php echo nl2br(htmlspecialchars($review['cons'])); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="review-footer">
                            <div class="review-author">
                                <span style="font-weight: 600;"><?php echo htmlspecialchars($review['author_name']); ?></span>
                                <?php if ($review['job_title']): ?>
                                    <span>•</span>
                                    <span><?php echo htmlspecialchars($review['job_title']); ?></span>
                                <?php endif; ?>
                                <?php if ($review['employment_status']): ?>
                                    <span>•</span>
                                    <span><?php echo ucfirst($review['employment_status']); ?> Employee</span>
                                <?php endif; ?>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <!-- Bookmark Button -->
                                <div class="review-actions">
                                    <?php if (isLoggedIn()): ?>
                                        <button onclick="toggleBookmark(<?php echo $review['id']; ?>, this)" 
                                                class="btn-icon bookmark-btn"
                                                data-review-id="<?php echo $review['id']; ?>">
                                            <span class="bookmark-icon">🔖</span>
                                            <span class="bookmark-text">Bookmark</span>
                                        </button>
                                    <?php else: ?>
                                        <a href="login.php" class="btn-icon">
                                            🔖 Login to Bookmark
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <?php echo timeAgo($review['created_at']); ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php
                        // Get comments for this review
                        $commentsQuery = "SELECT * FROM comments WHERE review_id = {$review['id']} ORDER BY created_at ASC";
                        $comments = mysqli_query($conn, $commentsQuery);
                        $commentCount = mysqli_num_rows($comments);
                        
                        if ($commentCount > 0):
                        ?>
                            <div class="comments-section">
                                <h4 style="margin-bottom: 1rem; color: #5f6368; font-size: 0.875rem; font-weight: 600;">
                                    💬 <?php echo $commentCount; ?> Comment<?php echo $commentCount !== 1 ? 's' : ''; ?>
                                </h4>
                                
                                <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                                    <div class="comment">
                                        <div class="comment-header">
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <span class="comment-author"><?php echo htmlspecialchars($comment['author_name']); ?></span>
                                                <?php echo getSentimentBadge($comment['sentiment']); ?>
                                            </div>
                                            <span style="font-size: 0.75rem; color: #9ca3af;">
                                                <?php echo timeAgo($comment['created_at']); ?>
                                            </span>
                                        </div>
                                        <p class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- User Comment Form -->
                        <?php if (isLoggedIn()): ?>
                            <div class="user-comment-form">
                                <form onsubmit="addUserComment(event, <?php echo $review['id']; ?>)" id="commentForm<?php echo $review['id']; ?>">
                                    <div class="form-group">
                                        <textarea 
                                            name="comment_text" 
                                            class="form-control" 
                                            placeholder="Share your thoughts on this review..." 
                                            rows="3" 
                                            required></textarea>
                                    </div>
                                    <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                                        <select name="sentiment" class="form-control" style="max-width: 150px;">
                                            <option value="neutral">😐 Neutral</option>
                                            <option value="happy">😊 Happy</option>
                                            <option value="sad">😔 Sad</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary">
                                            Post Comment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="login-prompt">
                                <a href="login.php" class="btn-outline">
                                    💬 Login to add comments
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page - 1; ?>&sentiment=<?php echo $sentiment; ?>&sort=<?php echo $sort; ?>">← Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <?php if ($i === $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?slug=<?php echo $slug; ?>&page=<?php echo $i; ?>&sentiment=<?php echo $sentiment; ?>&sort=<?php echo $sort; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page + 1; ?>&sentiment=<?php echo $sentiment; ?>&sort=<?php echo $sort; ?>">Next →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
