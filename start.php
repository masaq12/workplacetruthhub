<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Start - Work Place Truth</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f9fafb;
            padding: 2rem;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        h1 {
            color: #0caa41;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            background: #0caa41;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-right: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #0a8a35;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #1861bf;
        }
        
        .btn-secondary:hover {
            background: #144fa3;
        }
        
        .step {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: #0caa41;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        
        .step-content h3 {
            margin-bottom: 0.5rem;
        }
        
        .status {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .status.success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status.warning {
            background: #fef3c7;
            color: #92400e;
        }
        
        code {
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.875rem;
        }
        
        .links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .link-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
        }
        
        .link-card:hover {
            border-color: #0caa41;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .link-card h3 {
            color: #0caa41;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Work Place Truth Quick Start</h1>
        <p style="color: #5f6368; font-size: 1.125rem; margin-bottom: 2rem;">
            Get your review platform up and running in 5 minutes!
        </p>
        
        <?php
        // Check if already installed
        $installed = false;
        $db_ok = false;
        
        if (file_exists('includes/config.php')) {
            require_once 'includes/config.php';
            $db_ok = $conn && @mysqli_ping($conn);
            
            if ($db_ok) {
                $result = @mysqli_query($conn, "SELECT COUNT(*) as count FROM companies");
                if ($result) {
                    $row = mysqli_fetch_assoc($result);
                    $installed = $row['count'] > 0;
                }
            }
        }
        ?>
        
        <?php if ($installed): ?>
            <div class="status success">
                ✅ System is installed and ready to use!
            </div>
        <?php elseif ($db_ok): ?>
            <div class="status warning">
                ⚠️ Database connected but no data found. Please import database.sql
            </div>
        <?php else: ?>
            <div class="status warning">
                ⚠️ Please follow the setup steps below
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Setup Steps</h2>
            
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Start XAMPP</h3>
                    <p>Open XAMPP Control Panel and start <strong>Apache</strong> and <strong>MySQL</strong></p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Import Database</h3>
                    <p>Open phpMyAdmin: <code>http://localhost/phpmyadmin</code></p>
                    <p>Import the file: <code>database.sql</code></p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Verify Installation</h3>
                    <p>Run the installation checker to ensure everything is working correctly</p>
                    <a href="install_check.php" class="btn" style="margin-top: 0.5rem;">
                        🔍 Run Installation Check
                    </a>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Start Using</h3>
                    <p>Access the platform and admin panel with default credentials:</p>
                    <p style="margin-top: 0.5rem;">
                        Username: <code>admin</code> | Password: <code>password</code>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Quick Links</h2>
            
            <div style="margin-bottom: 1rem;">
                <a href="index.php" class="btn">🏠 View Homepage</a>
                <a href="admin/login.php" class="btn btn-secondary">🔐 Admin Login</a>
                <a href="install_check.php" class="btn" style="background: #f59e0b;">🔍 Check Installation</a>
            </div>
            
            <div class="links">
                <a href="index.php" class="link-card">
                    <h3>🏠 Homepage</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Browse companies and reviews
                    </p>
                </a>
                
                <a href="companies.php" class="link-card">
                    <h3>🏢 All Companies</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Complete company listing
                    </p>
                </a>
                
                <a href="admin/dashboard.php" class="link-card">
                    <h3>📊 Admin Dashboard</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Manage reviews and companies
                    </p>
                </a>
                
                <a href="admin/bulk_reviews.php" class="link-card">
                    <h3>📤 Bulk Import</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Import reviews from CSV
                    </p>
                </a>
                
                <a href="admin/bulk_comments.php" class="link-card">
                    <h3>💬 Bulk Comments</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Generate comments automatically
                    </p>
                </a>
                
                <a href="admin/companies.php" class="link-card">
                    <h3>🏢 Manage Companies</h3>
                    <p style="color: #5f6368; font-size: 0.875rem;">
                        Add, edit, or delete companies
                    </p>
                </a>
            </div>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 1rem;">📚 Documentation</h2>
            <p style="margin-bottom: 1rem; color: #5f6368;">
                Comprehensive guides to help you get started:
            </p>
            
            <div style="display: grid; gap: 1rem;">
                <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                    <h3 style="margin-bottom: 0.5rem;">📖 README.md</h3>
                    <p style="color: #5f6368; font-size: 0.875rem; margin-bottom: 0.5rem;">
                        Project overview, features, and quick start guide
                    </p>
                    <a href="README.md" style="color: #0caa41; font-weight: 600; text-decoration: none;">View File →</a>
                </div>
                
                <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                    <h3 style="margin-bottom: 0.5rem;">⚙️ SETUP_GUIDE.md</h3>
                    <p style="color: #5f6368; font-size: 0.875rem; margin-bottom: 0.5rem;">
                        Detailed installation and configuration instructions
                    </p>
                    <a href="SETUP_GUIDE.md" style="color: #0caa41; font-weight: 600; text-decoration: none;">View File →</a>
                </div>
                
                <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                    <h3 style="margin-bottom: 0.5rem;">👨‍💼 ADMIN_GUIDE.md</h3>
                    <p style="color: #5f6368; font-size: 0.875rem; margin-bottom: 0.5rem;">
                        Complete admin panel reference with step-by-step instructions
                    </p>
                    <a href="ADMIN_GUIDE.md" style="color: #0caa41; font-weight: 600; text-decoration: none;">View File →</a>
                </div>
                
                <div style="padding: 1rem; background: #f9fafb; border-radius: 8px;">
                    <h3 style="margin-bottom: 0.5rem;">✅ PROJECT_COMPLETE.md</h3>
                    <p style="color: #5f6368; font-size: 0.875rem; margin-bottom: 0.5rem;">
                        Feature checklist and completion summary
                    </p>
                    <a href="PROJECT_COMPLETE.md" style="color: #0caa41; font-weight: 600; text-decoration: none;">View File →</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 style="margin-bottom: 1rem;">🎯 Testing Features</h2>
            
            <h3 style="margin-bottom: 0.5rem;">Test Bulk Import:</h3>
            <ol style="margin-left: 1.5rem; margin-bottom: 1.5rem; line-height: 1.8; color: #5f6368;">
                <li>Login to admin panel</li>
                <li>Go to "Bulk Reviews"</li>
                <li>Upload <code>sample_reviews_import.csv</code> (20 reviews included)</li>
                <li>Check import results</li>
                <li>View company pages to see new reviews</li>
            </ol>
            
            <h3 style="margin-bottom: 0.5rem;">Test Bulk Comments:</h3>
            <ol style="margin-left: 1.5rem; line-height: 1.8; color: #5f6368;">
                <li>Login to admin panel</li>
                <li>Go to "Bulk Comments"</li>
                <li>Select "TechCorp Solutions"</li>
                <li>Generate 20 happy comments</li>
                <li>Visit TechCorp page to see comments</li>
            </ol>
        </div>
        
        <div class="card" style="background: #f0fdf4; border: 2px solid #86efac;">
            <h2 style="color: #065f46; margin-bottom: 1rem;">💡 Pro Tips</h2>
            <ul style="margin-left: 1.5rem; line-height: 1.8; color: #065f46;">
                <li>Always run <strong>install_check.php</strong> first to verify setup</li>
                <li>Change default admin password immediately</li>
                <li>Use <strong>sample_reviews_import.csv</strong> to test bulk import</li>
                <li>Check <strong>ADMIN_GUIDE.md</strong> for detailed instructions</li>
                <li>Backup database before making bulk changes</li>
            </ul>
        </div>
        
        <div style="text-align: center; padding: 2rem; color: #9ca3af;">
            <p>Need help? Check the documentation files or run the installation checker.</p>
            <p style="margin-top: 0.5rem;">Made with ❤️ using PHP, MySQL, and modern web technologies</p>
        </div>
    </div>
</body>
</html>
