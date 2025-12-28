<?php
require_once 'includes/config.php';

$pageTitle = "Home";

// Get top rated companies
$topCompaniesQuery = "
    SELECT c.*, 
           COUNT(r.id) as review_count, 
           COALESCE(AVG(r.rating), 0) as avg_rating
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active'
    GROUP BY c.id
    HAVING review_count > 0
    ORDER BY avg_rating DESC, review_count DESC
    LIMIT 8
";
$topCompanies = mysqli_query($conn, $topCompaniesQuery);

// Get statistics
$statsQuery = "
    SELECT 
        (SELECT COUNT(*) FROM companies WHERE status = 'active') as total_companies,
        (SELECT COUNT(*) FROM reviews WHERE status = 'approved') as total_reviews,
        (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE status = 'approved') as avg_rating
";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $statsQuery));

include 'includes/header.php';
?>

<div class="container">
    <!-- Hero Section -->
    <div style="text-align: center; padding: 4rem 0;">
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: #1d1d1d;">
            Find Your Dream Company
        </h1>
        <p style="font-size: 1.25rem; color: #5f6368; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Read honest reviews from real employees and make informed career decisions.
        </p>
        
        <!-- Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; max-width: 800px; margin: 3rem auto;">
            <div class="stat">
                <div class="stat-value"><?php echo number_format($stats['total_companies']); ?></div>
                <div class="stat-label">Companies</div>
            </div>
            <div class="stat">
                <div class="stat-value"><?php echo number_format($stats['total_reviews']); ?></div>
                <div class="stat-label">Reviews</div>
            </div>
            <div class="stat">
                <div class="stat-value"><?php echo number_format($stats['avg_rating'], 1); ?> ★</div>
                <div class="stat-label">Average Rating</div>
            </div>
        </div>
    </div>
    
    <!-- Top Companies -->
    <section>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 2rem;">Top Rated Companies</h2>
            <a href="companies.php" class="btn btn-outline">View All Companies →</a>
        </div>
        
        <div class="companies-grid">
            <?php while ($company = mysqli_fetch_assoc($topCompanies)): ?>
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
                            <div class="stat-value"><?php echo number_format($company['avg_rating'], 1); ?></div>
                            <div class="stat-label">
                                <?php echo getStarRating($company['avg_rating']); ?>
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
    </section>
    
    <!-- Features Section -->
    <section style="margin-top: 4rem; padding: 4rem 0; background: white; border-radius: 12px; text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 3rem;">Why Use Work Place Truth?</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem;">
            <div>
                <div style="width: 60px; height: 60px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Honest Reviews</h3>
                <p style="color: #5f6368;">Read authentic feedback from current and former employees.</p>
            </div>
            
            <div>
                <div style="width: 60px; height: 60px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#065f46" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Verified Employees</h3>
                <p style="color: #5f6368;">Reviews from verified employees you can trust.</p>
            </div>
            
            <div>
                <div style="width: 60px; height: 60px; background: #fef3c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#92400e" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Real-Time Updates</h3>
                <p style="color: #5f6368;">Get the latest reviews and company information.</p>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
