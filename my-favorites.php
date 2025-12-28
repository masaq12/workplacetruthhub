<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$pageTitle = "My Favorite Companies";
$user_id = getUserId();

// Get user's favorite companies
$favoritesQuery = "
    SELECT c.*, 
           COUNT(r.id) as review_count,
           COALESCE(AVG(r.rating), 0) as avg_rating,
           fc.created_at as favorited_at
    FROM favorite_companies fc
    JOIN companies c ON fc.company_id = c.id
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE fc.user_id = {$user_id} AND c.status = 'active'
    GROUP BY c.id
    ORDER BY fc.created_at DESC
";
$favorites = mysqli_query($conn, $favoritesQuery);
$favoriteCount = mysqli_num_rows($favorites);

include 'includes/header.php';
?>

<div class="container">
    <div style="margin: 2rem 0;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">💚 My Favorite Companies</h1>
        <p style="color: #5f6368; font-size: 1.125rem;">
            You have <?php echo $favoriteCount; ?> favorite compan<?php echo $favoriteCount !== 1 ? 'ies' : 'y'; ?>
        </p>
    </div>
    
    <?php if ($favoriteCount === 0): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px;">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" style="margin: 0 auto 1rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <h2 style="color: #5f6368; margin-bottom: 1rem;">No favorites yet</h2>
            <p style="color: #9ca3af; margin-bottom: 2rem;">
                Start exploring companies and click the heart icon to save your favorites!
            </p>
            <a href="companies.php" class="btn btn-primary">Browse Companies</a>
        </div>
    <?php else: ?>
        <div class="companies-grid">
            <?php while ($company = mysqli_fetch_assoc($favorites)): ?>
                <div class="company-card">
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
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                        <a href="company.php?slug=<?php echo htmlspecialchars($company['slug']); ?>" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none;">
                            View Company
                        </a>
                        <button onclick="removeFavorite(<?php echo $company['id']; ?>, this)" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;">
                            ❤️ Remove
                        </button>
                    </div>
                    
                    <div style="text-align: center; margin-top: 0.5rem; font-size: 0.75rem; color: #9ca3af;">
                        Added <?php echo timeAgo($company['favorited_at']); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function removeFavorite(companyId, button) {
    if (!confirm('Remove this company from your favorites?')) {
        return;
    }
    
    fetch('api/favorite_company.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=toggle&company_id=' + companyId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            button.closest('.company-card').remove();
            showNotification('Removed from favorites', 'success');
            
            // Reload if no more favorites
            if (document.querySelectorAll('.company-card').length === 0) {
                location.reload();
            }
        } else {
            showNotification(data.message || 'Error removing favorite', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing favorite', 'error');
    });
}
</script>
