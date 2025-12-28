<?php
require_once '../includes/config.php';
requireAdmin();

$message = '';
$error = '';
$stats = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, ['csv', 'txt'])) {
            $handle = fopen($file['tmp_name'], 'r');
            
            // Read header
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
                $company_slug = sanitize($conn, $data[0]);
                $title = sanitize($conn, $data[1]);
                $body = sanitize($conn, $data[2]);
                $rating = floatval($data[3]);
                $sentiment = sanitize($conn, strtolower($data[4]));
                $is_verified = isset($data[5]) ? (int)$data[5] : 0;
                $is_demo = isset($data[6]) ? (int)$data[6] : 1;
                $author = isset($data[7]) ? sanitize($conn, $data[7]) : 'Anonymous';
                $job_title = isset($data[8]) ? sanitize($conn, $data[8]) : '';
                $employment_status = isset($data[9]) ? sanitize($conn, $data[9]) : 'current';
                $pros = isset($data[10]) ? sanitize($conn, $data[10]) : '';
                $cons = isset($data[11]) ? sanitize($conn, $data[11]) : '';
                $created_at = isset($data[12]) && $data[12] ? sanitize($conn, $data[12]) : date('Y-m-d H:i:s');
                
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
                $companyQuery = "SELECT id FROM companies WHERE slug = '$company_slug'";
                $companyResult = mysqli_query($conn, $companyQuery);
                
                if (mysqli_num_rows($companyResult) === 0) {
                    $skipped++;
                    $errors[] = "Company not found: $company_slug";
                    continue;
                }
                
                $company = mysqli_fetch_assoc($companyResult);
                $company_id = $company['id'];
                
                // Insert review
                $query = "INSERT INTO reviews 
                         (company_id, title, body, rating, sentiment, pros, cons, is_verified, is_demo, 
                          author_name, job_title, employment_status, status, created_at) 
                         VALUES 
                         ($company_id, '$title', '$body', $rating, '$sentiment', " . 
                         ($pros ? "'$pros'" : "NULL") . ", " . 
                         ($cons ? "'$cons'" : "NULL") . ", " . 
                         "$is_verified, $is_demo, '$author', '$job_title', '$employment_status', 'approved', '$created_at')";
                
                if (mysqli_query($conn, $query)) {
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
            
            // Log activity
            $details = "Bulk imported $inserted reviews";
            mysqli_query($conn, "INSERT INTO activity_logs (admin_id, action, details, ip_address) 
                                VALUES ({$_SESSION['admin_id']}, 'bulk_import_reviews', '$details', '{$_SERVER['REMOTE_ADDR']}')");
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
    <title>Bulk Import Reviews - Work Place Truth Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div style="display: grid; grid-template-columns: 250px 1fr;">
        <?php include 'includes/sidebar.php'; ?>

        <div class="admin-content">
            <h1 style="margin-bottom: 2rem;">Bulk Import Reviews</h1>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                    <?php if (!empty($stats['errors'])): ?>
                        <details style="margin-top: 1rem;">
                            <summary style="cursor: pointer; font-weight: 600;">View Errors (<?php echo count($stats['errors']); ?>)</summary>
                            <ul style="margin-top: 0.5rem;">
                                <?php foreach ($stats['errors'] as $err): ?>
                                    <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="table-container" style="margin-bottom: 2rem;">
                <div style="padding: 1.5rem;">
                    <h2 style="margin-bottom: 1rem;">CSV Format Instructions</h2>
                    <p style="margin-bottom: 1rem; color: var(--text-light);">
                        Your CSV file should contain the following columns in this exact order:
                    </p>
                    <ol style="margin-left: 1.5rem; line-height: 1.8; color: var(--text-light);">
                        <li><strong>company_slug</strong> - Company slug (must exist in database)</li>
                        <li><strong>title</strong> - Review title (required)</li>
                        <li><strong>body</strong> - Review body text (required)</li>
                        <li><strong>rating</strong> - Rating from 1 to 5 (required)</li>
                        <li><strong>sentiment</strong> - happy, sad, or neutral (required)</li>
                        <li><strong>is_verified</strong> - 1 or 0 (optional, default: 0)</li>
                        <li><strong>is_demo</strong> - 1 or 0 (optional, default: 1)</li>
                        <li><strong>author_name</strong> - Author name (optional, default: Anonymous)</li>
                        <li><strong>job_title</strong> - Job title (optional)</li>
                        <li><strong>employment_status</strong> - current or former (optional, default: current)</li>
                        <li><strong>pros</strong> - Pros text (optional)</li>
                        <li><strong>cons</strong> - Cons text (optional)</li>
                        <li><strong>created_at</strong> - Timestamp (optional, default: now)</li>
                    </ol>
                    
                    <button class="btn btn-secondary mt-2" onclick="downloadSample()">📥 Download Sample CSV</button>
                </div>
            </div>

            <div class="table-container" style="margin-bottom: 2rem;">
                <div style="padding: 1.5rem;">
                    <h2 style="margin-bottom: 1rem;">Available Companies</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                        <?php while ($company = mysqli_fetch_assoc($companies)): ?>
                            <div style="padding: 1rem; background: var(--bg-light); border-radius: 8px;">
                                <strong><?php echo htmlspecialchars($company['name']); ?></strong><br>
                                <code style="font-size: 0.85rem; color: var(--primary-color);"><?php echo htmlspecialchars($company['slug']); ?></code>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <div style="padding: 1.5rem;">
                    <h2 style="margin-bottom: 1rem;">Upload CSV File</h2>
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
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function downloadSample() {
            const csv = `company_slug,title,body,rating,sentiment,is_verified,is_demo,author_name,job_title,employment_status,pros,cons,created_at
tech-innovators-inc,Great workplace,I love working here. The culture is amazing and the team is supportive.,4.5,happy,1,1,John Doe,Software Engineer,current,Great culture|Supportive team|Good benefits,Sometimes stressful,2024-01-15 10:30:00
tech-innovators-inc,Could be better,The work is interesting but management needs improvement.,3.0,neutral,0,1,Jane Smith,Product Manager,former,Interesting projects,Poor management|Lack of communication,2024-01-10 14:20:00`;
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'sample_reviews.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
