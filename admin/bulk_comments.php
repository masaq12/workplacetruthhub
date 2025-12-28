<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Bulk Generate Comments";
$message = '';
$error = '';

// Comment templates
$happyTemplates = [
    "I completely agree! This company has been great for my career.",
    "This matches my experience exactly. Great workplace!",
    "Couldn't have said it better. The culture here is amazing.",
    "I had the same positive experience. Highly recommend!",
    "This is spot on. The management really cares about employees.",
    "My thoughts exactly! Love working here.",
    "I've experienced the same. The benefits are outstanding.",
    "This resonates with my experience. Great team environment!",
    "100% agree. Best company I've worked for.",
    "Same here! The work-life balance is excellent.",
    "This reflects my experience perfectly. Great opportunities for growth.",
    "I can relate to this. The company truly values its employees.",
    "Exactly my experience! Very supportive management.",
    "This is accurate. Amazing colleagues and interesting projects.",
    "I've found the same. Professional development is a priority here."
];

$sadTemplates = [
    "Unfortunately, I had a similar negative experience.",
    "This is concerning. I hope management addresses these issues.",
    "I experienced similar problems. Change is needed.",
    "This matches what I've observed. Disappointing.",
    "I can relate to these concerns. Things need to improve.",
    "I've noticed the same issues. Hope things get better.",
    "This reflects my experience too. Management should take note.",
    "Similar story here. These are valid concerns.",
    "I've seen the same problems. Hopefully improvements are coming.",
    "This aligns with my observations. Action is needed.",
    "I experienced this as well. It's a significant issue.",
    "Unfortunately accurate. These concerns are widespread.",
    "I've noticed similar shortcomings. Change would be beneficial.",
    "This resonates with my experience. Leadership needs to listen.",
    "I can confirm these issues exist. Improvement is necessary."
];

// Handle comment generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = intval($_POST['company_id'] ?? 0);
    $review_id = intval($_POST['review_id'] ?? 0);
    $count = min(100, max(1, intval($_POST['count'] ?? 10)));
    $sentiment = sanitize($_POST['sentiment'] ?? 'happy');
    
    if (!in_array($sentiment, ['happy', 'sad'])) {
        $sentiment = 'happy';
    }
    
    $templates = $sentiment === 'happy' ? $happyTemplates : $sadTemplates;
    $generated = 0;
    
    // Get reviews to comment on
    $reviewsQuery = "";
    if ($review_id > 0) {
        $reviewsQuery = "SELECT id FROM reviews WHERE id = {$review_id}";
    } elseif ($company_id > 0) {
        $reviewsQuery = "SELECT id FROM reviews WHERE company_id = {$company_id} AND status = 'approved' ORDER BY created_at DESC LIMIT 20";
    } else {
        $error = "Please select a company or specific review";
    }
    
    if (!$error) {
        $reviews = mysqli_query($conn, $reviewsQuery);
        $reviewIds = [];
        
        while ($review = mysqli_fetch_assoc($reviews)) {
            $reviewIds[] = $review['id'];
        }
        
        if (empty($reviewIds)) {
            $error = "No reviews found for the selected company";
        } else {
            $commentsPerReview = ceil($count / count($reviewIds));
            
            foreach ($reviewIds as $rid) {
                for ($i = 0; $i < $commentsPerReview && $generated < $count; $i++) {
                    $template = $templates[array_rand($templates)];
                    $author = "User" . rand(100, 999);
                    
                    // Random timestamp within last 30 days
                    $daysAgo = rand(0, 30);
                    $hoursAgo = rand(0, 23);
                    $timestamp = date('Y-m-d H:i:s', strtotime("-{$daysAgo} days -{$hoursAgo} hours"));
                    
                    $stmt = mysqli_prepare($conn, "INSERT INTO comments (review_id, comment_text, sentiment, author_name, is_demo, created_at) VALUES (?, ?, ?, ?, 1, ?)");
                    mysqli_stmt_bind_param($stmt, "issss", $rid, $template, $sentiment, $author, $timestamp);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $generated++;
                    }
                }
                
                if ($generated >= $count) break;
            }
            
            logActivity('Bulk Generate Comments', "Generated {$generated} {$sentiment} comments");
            $message = "Successfully generated {$generated} comments!";
        }
    }
}

// Get companies for dropdown
$companies = mysqli_query($conn, "SELECT id, name FROM companies WHERE status = 'active' ORDER BY name ASC");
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
            <li><a href="comments.php">💬 Comments</a></li>
            <li><a href="bulk_reviews.php">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php" class="active">📤 Bulk Comments</a></li>
            <li><a href="analytics.php">📈 Analytics</a></li>
            <li><a href="activity_logs.php">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Bulk Generate Comments</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Instructions -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1rem;">📋 How It Works</h2>
            <ul style="line-height: 2; color: #5f6368;">
                <li>Select a company to add comments to all its reviews</li>
                <li>Or select a specific review to add comments just to that review</li>
                <li>Choose the sentiment (Happy or Sad) for the comments</li>
                <li>Specify how many comments to generate</li>
                <li>Comments will be distributed across the selected reviews</li>
                <li>Each comment uses randomized templates for natural variation</li>
                <li>All generated comments are marked as demo data</li>
            </ul>
        </div>
        
        <!-- Generation Form -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1.5rem;">💬 Generate Comments</h2>
            
            <form method="POST">
                <div class="form-group">
                    <label for="company_id">Select Company</label>
                    <select id="company_id" name="company_id" class="form-control" onchange="loadReviews(this.value)">
                        <option value="">-- Select Company --</option>
                        <?php while ($company = mysqli_fetch_assoc($companies)): ?>
                            <option value="<?php echo $company['id']; ?>">
                                <?php echo htmlspecialchars($company['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="review_id">Or Select Specific Review (Optional)</label>
                    <select id="review_id" name="review_id" class="form-control">
                        <option value="">-- All reviews from selected company --</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sentiment">Comment Sentiment</label>
                    <select id="sentiment" name="sentiment" class="form-control" required>
                        <option value="happy">😊 Happy (Positive comments)</option>
                        <option value="sad">😔 Sad (Negative comments)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="count">Number of Comments (1-100)</label>
                    <input type="number" id="count" name="count" class="form-control" min="1" max="100" value="10" required>
                    <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #6b7280;">
                        Comments will be distributed across the selected reviews
                    </p>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    💬 Generate Comments
                </button>
            </form>
        </div>
        
        <!-- Preview Templates -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="admin-card">
                <h3 style="margin-bottom: 1rem; color: #10b981;">😊 Happy Comment Templates</h3>
                <div style="max-height: 400px; overflow-y: auto;">
                    <?php foreach ($happyTemplates as $template): ?>
                        <div style="padding: 0.75rem; background: #f0fdf4; border-radius: 6px; margin-bottom: 0.5rem; font-size: 0.875rem;">
                            <?php echo htmlspecialchars($template); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="admin-card">
                <h3 style="margin-bottom: 1rem; color: #ef4444;">😔 Sad Comment Templates</h3>
                <div style="max-height: 400px; overflow-y: auto;">
                    <?php foreach ($sadTemplates as $template): ?>
                        <div style="padding: 0.75rem; background: #fef2f2; border-radius: 6px; margin-bottom: 0.5rem; font-size: 0.875rem;">
                            <?php echo htmlspecialchars($template); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
    function loadReviews(companyId) {
        const reviewSelect = document.getElementById('review_id');
        reviewSelect.innerHTML = '<option value="">-- All reviews from selected company --</option>';
        
        if (!companyId) return;
        
        fetch(`../api/get_reviews.php?company_id=${companyId}`)
            .then(response => response.json())
            .then(reviews => {
                reviews.forEach(review => {
                    const option = document.createElement('option');
                    option.value = review.id;
                    option.textContent = `${review.title} (${review.rating}★)`;
                    reviewSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading reviews:', error));
    }
    </script>
</body>
</html>
