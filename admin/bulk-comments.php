<?php
require_once '../includes/config.php';
requireAdmin();

$message = '';
$error = '';

// Comment templates
$happyTemplates = [
    "I completely agree with this review. This company is fantastic!",
    "This mirrors my experience exactly. Great place to work!",
    "Thanks for sharing! I've had a similar positive experience.",
    "Well said! The culture here is truly exceptional.",
    "I couldn't agree more. Best decision I made joining this company.",
    "This is spot on. The management really cares about employees.",
    "Great review! I've also found the work environment to be excellent.",
    "Totally agree! The benefits and perks are amazing here.",
    "This reflects my thoughts perfectly. Love working here!",
    "Excellent summary. The team collaboration is unmatched."
];

$sadTemplates = [
    "I had a similar negative experience. Management needs to address these issues.",
    "Unfortunately, I agree with your assessment. Things need to improve.",
    "This is accurate. I faced the same problems during my time there.",
    "Sadly, this matches my experience. Hope they make changes soon.",
    "I can relate to this. The workplace culture needs serious work.",
    "This is concerning. I've observed the same issues.",
    "Thanks for the honest review. I experienced similar challenges.",
    "This is disappointing but true. Leadership really dropped the ball.",
    "I've seen these problems too. They really need to fix this.",
    "Unfortunately accurate. The work-life balance is non-existent."
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = isset($_POST['company_id']) ? (int)$_POST['company_id'] : 0;
    $review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
    $count = isset($_POST['count']) ? (int)$_POST['count'] : 0;
    $sentiment = sanitize($conn, $_POST['sentiment']);
    
    if ($count < 1 || $count > 100) {
        $error = "Count must be between 1 and 100.";
    } elseif (!in_array($sentiment, ['happy', 'sad'])) {
        $error = "Invalid sentiment.";
    } else {
        $templates = $sentiment === 'happy' ? $happyTemplates : $sadTemplates;
        $inserted = 0;
        
        // Get reviews to comment on
        $reviewQuery = "SELECT id FROM reviews WHERE status = 'approved'";
        if ($company_id > 0) {
            $reviewQuery .= " AND company_id = $company_id";
        }
        if ($review_id > 0) {
            $reviewQuery .= " AND id = $review_id";
        }
        $reviewQuery .= " ORDER BY created_at DESC LIMIT 50";
        
        $reviews = mysqli_query($conn, $reviewQuery);
        $reviewIds = [];
        while ($r = mysqli_fetch_assoc($reviews)) {
            $reviewIds[] = $r['id'];
        }
        
        if (empty($reviewIds)) {
            $error = "No reviews found to comment on.";
        } else {
            for ($i = 0; $i < $count; $i++) {
                // Pick random review and template
                $targetReviewId = $reviewIds[array_rand($reviewIds)];
                $template = $templates[array_rand($templates)];
                
                // Generate random timestamp within last 30 days
                $daysAgo = rand(0, 30);
                $hoursAgo = rand(0, 23);
                $minsAgo = rand(0, 59);
                $timestamp = date('Y-m-d H:i:s', strtotime("-$daysAgo days -$hoursAgo hours -$minsAgo minutes"));
                
                // Random author names
                $authors = [
                    'Current Employee', 'Former Employee', 'Anonymous', 
                    'Team Member', 'Software Engineer', 'Product Manager',
                    'Designer', 'Data Analyst', 'Marketing Specialist'
                ];
                $author = $authors[array_rand($authors)];
                
                $query = "INSERT INTO comments (review_id, comment_text, sentiment, author_name, is_demo, created_at) 
                         VALUES ($targetReviewId, '$template', '$sentiment', '$author', 1, '$timestamp')";
                
                if (mysqli_query($conn, $query)) {
                    $inserted++;
                }
            }
            
            $message = "Successfully generated $inserted comments!";
            
            // Log activity
            $details = "Generated $inserted bulk comments with sentiment: $sentiment";
            mysqli_query($conn, "INSERT INTO activity_logs (admin_id, action, details, ip_address) 
                                VALUES ({$_SESSION['admin_id']}, 'bulk_generate_comments', '$details', '{$_SERVER['REMOTE_ADDR']}')");
        }
    }
}

// Get companies
$companies = mysqli_query($conn, "
    SELECT c.id, c.name, COUNT(r.id) as review_count
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    GROUP BY c.id
    HAVING review_count > 0
    ORDER BY c.name ASC
");

// Get recent reviews
$recentReviews = mysqli_query($conn, "
    SELECT r.id, r.title, c.name as company_name
    FROM reviews r
    JOIN companies c ON r.company_id = c.id
    WHERE r.status = 'approved'
    ORDER BY r.created_at DESC
    LIMIT 20
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Generate Comments - Work Place Truth Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div style="display: grid; grid-template-columns: 250px 1fr;">
        <?php include 'includes/sidebar.php'; ?>

        <div class="admin-content">
            <h1 style="margin-bottom: 2rem;">Bulk Generate Comments</h1>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="alert alert-info" style="margin-bottom: 2rem;">
                <strong>ℹ️ How it works:</strong> This tool generates random comments using pre-defined templates. 
                Comments will be distributed across reviews with randomized timestamps within the last 30 days.
            </div>

            <div class="table-container">
                <div style="padding: 1.5rem;">
                    <h2 style="margin-bottom: 1.5rem;">Generate Comments</h2>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="target">Target</label>
                            <select id="target" class="form-control" onchange="handleTargetChange()">
                                <option value="all">All Reviews</option>
                                <option value="company">Specific Company</option>
                                <option value="review">Specific Review</option>
                            </select>
                        </div>

                        <div class="form-group" id="companyGroup" style="display: none;">
                            <label for="company_id">Select Company</label>
                            <select id="company_id" name="company_id" class="form-control">
                                <option value="0">-- Select Company --</option>
                                <?php while ($company = mysqli_fetch_assoc($companies)): ?>
                                    <option value="<?php echo $company['id']; ?>">
                                        <?php echo htmlspecialchars($company['name']); ?> 
                                        (<?php echo $company['review_count']; ?> reviews)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group" id="reviewGroup" style="display: none;">
                            <label for="review_id">Select Review</label>
                            <select id="review_id" name="review_id" class="form-control">
                                <option value="0">-- Select Review --</option>
                                <?php while ($review = mysqli_fetch_assoc($recentReviews)): ?>
                                    <option value="<?php echo $review['id']; ?>">
                                        [<?php echo htmlspecialchars($review['company_name']); ?>] 
                                        <?php echo htmlspecialchars(substr($review['title'], 0, 60)); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="count">Number of Comments (1-100)</label>
                            <input 
                                type="number" 
                                id="count" 
                                name="count" 
                                class="form-control" 
                                min="1" 
                                max="100" 
                                value="10" 
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="sentiment">Sentiment</label>
                            <select id="sentiment" name="sentiment" class="form-control" required>
                                <option value="happy">😊 Happy (Positive comments)</option>
                                <option value="sad">😞 Sad (Negative comments)</option>
                            </select>
                        </div>

                        <div class="alert alert-warning">
                            <strong>⚠️ Note:</strong> Generated comments will be marked as "demo" and spread across 
                            reviews with randomized timestamps. This is for demonstration purposes only.
                        </div>

                        <button type="submit" class="btn btn-primary">
                            💬 Generate Comments
                        </button>
                    </form>
                </div>
            </div>

            <!-- Comment Templates Preview -->
            <div class="table-container" style="margin-top: 2rem;">
                <div style="padding: 1.5rem;">
                    <h2 style="margin-bottom: 1rem;">Comment Templates Preview</h2>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div>
                            <h3 style="color: var(--success); margin-bottom: 1rem;">😊 Happy Templates</h3>
                            <ul style="list-style-position: inside; color: var(--text-light);">
                                <?php foreach (array_slice($happyTemplates, 0, 5) as $template): ?>
                                    <li style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($template); ?></li>
                                <?php endforeach; ?>
                                <li style="margin-top: 0.5rem;"><em>...and <?php echo count($happyTemplates) - 5; ?> more</em></li>
                            </ul>
                        </div>
                        
                        <div>
                            <h3 style="color: var(--danger); margin-bottom: 1rem;">😞 Sad Templates</h3>
                            <ul style="list-style-position: inside; color: var(--text-light);">
                                <?php foreach (array_slice($sadTemplates, 0, 5) as $template): ?>
                                    <li style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($template); ?></li>
                                <?php endforeach; ?>
                                <li style="margin-top: 0.5rem;"><em>...and <?php echo count($sadTemplates) - 5; ?> more</em></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function handleTargetChange() {
            const target = document.getElementById('target').value;
            const companyGroup = document.getElementById('companyGroup');
            const reviewGroup = document.getElementById('reviewGroup');
            const companySelect = document.getElementById('company_id');
            const reviewSelect = document.getElementById('review_id');
            
            // Reset
            companyGroup.style.display = 'none';
            reviewGroup.style.display = 'none';
            companySelect.value = '0';
            reviewSelect.value = '0';
            
            if (target === 'company') {
                companyGroup.style.display = 'block';
            } else if (target === 'review') {
                reviewGroup.style.display = 'block';
            }
        }
    </script>
</body>
</html>
