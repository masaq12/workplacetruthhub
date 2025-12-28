<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Bulk Import Reviews";
$message = '';
$error = '';
$stats = [];

// Handle CSV upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, ['csv', 'txt'])) {
            $handle = fopen($file['tmp_name'], 'r');
            
            // Skip header
            $header = fgetcsv($handle);
            
            $inserted = 0;
            $skipped = 0;
            $errors = [];
            
            while (($data = fgetcsv($handle)) !== false) {
                if (count($data) < 5) {
                    $skipped++;
                    continue;
                }
                
                // Map CSV columns
                $company_slug = sanitize($data[0]);
                $title = sanitize($data[1]);
                $body = sanitize($data[2]);
                $rating = floatval($data[3]);
                $sentiment = sanitize(strtolower($data[4]));
                $is_verified = isset($data[5]) ? (int)$data[5] : 0;
                $is_demo = isset($data[6]) ? (int)$data[6] : 1;
                $author = isset($data[7]) ? sanitize($data[7]) : 'Anonymous';
                $job_title = isset($data[8]) ? sanitize($data[8]) : '';
                $employment_status = isset($data[9]) ? sanitize($data[9]) : 'current';
                $pros = isset($data[10]) ? sanitize($data[10]) : '';
                $cons = isset($data[11]) ? sanitize($data[11]) : '';
                // Handle created_at date properly
                $created_at = date('Y-m-d H:i:s');
                if (isset($data[12]) && !empty(trim($data[12]))) {
                    $dateStr = trim($data[12]);
                    // Try to parse the date
                    $timestamp = strtotime($dateStr);
                    if ($timestamp !== false) {
                        $created_at = date('Y-m-d H:i:s', $timestamp);
                    }
                }
                
                // Validate sentiment
                if (!in_array($sentiment, ['happy', 'sad', 'neutral'])) {
                    $sentiment = 'neutral';
                }
                
                // Validate rating
                if ($rating < 1 || $rating > 5) {
                    $skipped++;
                    $errors[] = "Invalid rating for review: $title";
                    continue;
                }
                
                // Get company ID
                $companyStmt = mysqli_prepare($conn, "SELECT id FROM companies WHERE slug = ?");
                mysqli_stmt_bind_param($companyStmt, "s", $company_slug);
                mysqli_stmt_execute($companyStmt);
                $companyResult = mysqli_stmt_get_result($companyStmt);
                
                if (mysqli_num_rows($companyResult) === 0) {
                    $skipped++;
                    $errors[] = "Company not found: $company_slug";
                    continue;
                }
                
                $company = mysqli_fetch_assoc($companyResult);
                $company_id = $company['id'];
                
                // Insert review
                $stmt = mysqli_prepare($conn, "INSERT INTO reviews 
                         (company_id, title, body, rating, sentiment, pros, cons, is_verified, is_demo, 
                          author_name, job_title, employment_status, status, created_at) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'approved', ?)");
                mysqli_stmt_bind_param($stmt, "issdssssissss", 
                    $company_id, $title, $body, $rating, $sentiment, 
                    $pros, $cons, $is_verified, $is_demo, $author, 
                    $job_title, $employment_status, $created_at);
                
                if (mysqli_stmt_execute($stmt)) {
                    $inserted++;
                } else {
                    $skipped++;
                    $errors[] = "Failed to insert: $title - " . mysqli_error($conn);
                }
            }
            
            fclose($handle);
            
            $stats['inserted'] = $inserted;
            $stats['skipped'] = $skipped;
            $stats['errors'] = $errors;
            
            $message = "Bulk import completed! Inserted: $inserted, Skipped: $skipped";
            logActivity('Bulk Import Reviews', "Imported $inserted reviews");
        } else {
            $error = "Invalid file format. Please upload a CSV file.";
        }
    } else {
        $error = "File upload error.";
    }
}

// Get companies for reference
$companies = mysqli_query($conn, "SELECT id, name, slug FROM companies ORDER BY name ASC");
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
            <li><a href="bulk_reviews.php" class="active">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php">📤 Bulk Comments</a></li>
            <li><a href="analytics.php">📈 Analytics</a></li>
            <li><a href="activity_logs.php">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Bulk Import Reviews</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
                <?php if (!empty($stats['errors'])): ?>
                    <details style="margin-top: 1rem;">
                        <summary style="cursor: pointer; font-weight: 600;">View Errors (<?php echo count($stats['errors']); ?>)</summary>
                        <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                            <?php foreach ($stats['errors'] as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Instructions -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1rem;">📋 CSV Format Instructions</h2>
            <p style="margin-bottom: 1rem; color: #5f6368;">
                Your CSV file should contain the following columns in this exact order:
            </p>
            <ol style="margin-left: 1.5rem; line-height: 2; color: #5f6368;">
                <li><strong>company_slug</strong> - Company slug (must exist in database)</li>
                <li><strong>title</strong> - Review title (required)</li>
                <li><strong>body</strong> - Review body text (required)</li>
                <li><strong>rating</strong> - Rating from 1.0 to 5.0 (required)</li>
                <li><strong>sentiment</strong> - happy, sad, or neutral (required)</li>
                <li><strong>is_verified</strong> - 1 or 0 (optional, default: 0)</li>
                <li><strong>is_demo</strong> - 1 or 0 (optional, default: 1)</li>
                <li><strong>author_name</strong> - Author name (optional, default: Anonymous)</li>
                <li><strong>job_title</strong> - Job title (optional)</li>
                <li><strong>employment_status</strong> - current or former (optional, default: current)</li>
                <li><strong>pros</strong> - Pros text (optional)</li>
                <li><strong>cons</strong> - Cons text (optional)</li>
                <li><strong>created_at</strong> - Timestamp YYYY-MM-DD HH:MM:SS (optional, default: now)</li>
            </ol>
            
            <button class="btn btn-secondary" style="margin-top: 1rem;" onclick="downloadSample()">
                📥 Download Sample CSV
            </button>
        </div>
        
        <!-- Available Companies -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1rem;">Available Company Slugs</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                <?php mysqli_data_seek($companies, 0); while ($company = mysqli_fetch_assoc($companies)): ?>
                    <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                        <strong><?php echo htmlspecialchars($company['name']); ?></strong><br>
                        <code style="font-size: 0.875rem; color: #0caa41; background: white; padding: 0.25rem 0.5rem; border-radius: 4px; display: inline-block; margin-top: 0.5rem;">
                            <?php echo htmlspecialchars($company['slug']); ?>
                        </code>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <!-- Upload Form -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1rem;">📤 Upload CSV File</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="csv_file">Select CSV File</label>
                    <input type="file" id="csv_file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                </div>
                
                <div class="alert alert-warning">
                    <strong>⚠️ Important:</strong> All reviews will be automatically approved. Make sure your CSV data is clean and validated before uploading.
                </div>
                
                <button type="submit" class="btn btn-primary">
                    📤 Upload and Import Reviews
                </button>
            </form>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
    function downloadSample() {
        const csv = `company_slug,title,body,rating,sentiment,is_verified,is_demo,author_name,job_title,employment_status,pros,cons,created_at
techcorp-solutions,Great workplace environment,I have been working here for 3 years and it has been an amazing journey. The culture is fantastic and supportive.,4.5,happy,1,1,John Doe,Software Engineer,current,Great culture|Competitive salary|Good benefits,Sometimes deadlines are tight,2024-01-15 10:30:00
techcorp-solutions,Room for improvement,The work is interesting but management could be more transparent about decisions and company direction.,3.0,neutral,1,1,Jane Smith,Product Manager,former,Interesting projects|Smart colleagues,Poor communication from management,2024-01-10 14:20:00
global-finance-inc,Excellent benefits package,One of the best companies with comprehensive benefits. Management truly cares about work-life balance.,5.0,happy,1,1,Mike Johnson,Senior Analyst,current,Outstanding benefits|Supportive team|Career growth,Office location could be better,2024-02-05 09:15:00
global-finance-inc,High pressure environment,The compensation is good but the work-life balance is terrible. Long hours are expected regularly.,2.5,sad,0,1,Sarah Williams,Investment Banker,former,Good salary|Prestigious company,Very long hours|High stress,2024-01-20 16:45:00`;
        
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'sample_reviews.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }
    </script>
</body>
</html>
