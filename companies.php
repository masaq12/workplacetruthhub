<?php
require_once 'includes/config.php';

$pageTitle = "All Companies";

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$allowedSorts = ['name', 'rating', 'reviews'];
$sort = in_array($sort, $allowedSorts) ? $sort : 'name';

$orderBy = match($sort) {
    'rating' => 'avg_rating DESC, review_count DESC',
    'reviews' => 'review_count DESC, avg_rating DESC',
    default => 'c.name ASC'
};

// Get companies with stats
$companiesQuery = "
    SELECT c.*, 
           COUNT(r.id) as review_count, 
           COALESCE(AVG(r.rating), 0) as avg_rating
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active'
    GROUP BY c.id
    ORDER BY {$orderBy}
    LIMIT " . ITEMS_PER_PAGE . " OFFSET {$offset}
";
$companies = mysqli_query($conn, $companiesQuery);

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM companies WHERE status = 'active'";
$countResult = mysqli_fetch_assoc(mysqli_query($conn, $countQuery));
$totalPages = ceil($countResult['total'] / ITEMS_PER_PAGE);

include 'includes/header.php';
?>

<div class="container">
    <div style="margin: 2rem 0;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">All Companies</h1>
        <p style="color: #5f6368; font-size: 1.125rem;">
            Browse <?php echo number_format($countResult['total']); ?> companies and read authentic employee reviews.
        </p>
    </div>
    
    <!-- Sort Options -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 1rem; background: white; border-radius: 8px;">
        <div style="color: #5f6368;">
            Showing <?php echo $offset + 1; ?>-<?php echo min($offset + ITEMS_PER_PAGE, $countResult['total']); ?> of <?php echo number_format($countResult['total']); ?> companies
        </div>
        
        <div style="display: flex; align-items: center; gap: 1rem;">
            <label for="sortSelect" style="font-weight: 600;">Sort by:</label>
            <select id="sortSelect" class="sort-dropdown" onchange="window.location.href='companies.php?sort=' + this.value">
                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>Highest Rated</option>
                <option value="reviews" <?php echo $sort === 'reviews' ? 'selected' : ''; ?>>Most Reviewed</option>
            </select>
        </div>
    </div>
    
    <!-- Companies Grid -->
    <div class="companies-grid">
        <?php while ($company = mysqli_fetch_assoc($companies)): ?>
            <a href="company.php?slug=<?php echo htmlspecialchars($company['slug']); ?>" class="company-card">
                <div class="company-header">
                    <div class="company-logo">
                        <?php if ($company['logo'] && file_exists('uploads/logos/' . $company['logo'])): ?>
                            <img src="uploads/logos/<?php echo htmlspecialchars($company['logo']); ?>" 
                                 alt="<?php echo htmlspecialchars($company['name']); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <?php echo strtoupper(substr($company['name'], 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div class="company-info">
                        <h3><?php echo htmlspecialchars($company['name']); ?></h3>
                        <div class="company-meta">
                            <span><?php echo htmlspecialchars($company['industry'] ?? 'General'); ?></span>
                            <?php if ($company['company_size']): ?>
                                <span>•</span>
                                <span><?php echo htmlspecialchars($company['company_size']); ?> employees</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <?php if ($company['description']): ?>
                    <p class="company-description">
                        <?php echo htmlspecialchars($company['description']); ?>
                    </p>
                <?php endif; ?>
                
                <div class="company-stats">
                    <div class="stat">
                        <div class="stat-value"><?php echo $company['review_count'] > 0 ? number_format($company['avg_rating'], 1) : 'N/A'; ?></div>
                        <div class="stat-label">
                            <?php if ($company['review_count'] > 0): ?>
                                <?php echo getStarRating($company['avg_rating']); ?>
                            <?php else: ?>
                                <span style="color: #9ca3af;">No reviews yet</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="stat">
                        <div class="stat-value"><?php echo number_format($company['review_count']); ?></div>
                        <div class="stat-label">Reviews</div>
                    </div>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?>">← Previous</a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?>">Next →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
