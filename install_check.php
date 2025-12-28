<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Check - Work Place Truth</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0caa41 0%, #0a8a35 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            width: 100%;
            padding: 3rem;
        }
        
        h1 {
            color: #1d1d1d;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        
        .subtitle {
            color: #5f6368;
            margin-bottom: 2rem;
        }
        
        .check-item {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .check-item.success {
            background: #d1fae5;
            border: 1px solid #34d399;
        }
        
        .check-item.error {
            background: #fee2e2;
            border: 1px solid #f87171;
        }
        
        .check-item.warning {
            background: #fef3c7;
            border: 1px solid #fbbf24;
        }
        
        .icon {
            width: 24px;
            height: 24px;
            font-size: 1.5rem;
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            background: #0caa41;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 2rem;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #0a8a35;
            transform: translateY(-2px);
        }
        
        .info-box {
            background: #dbeafe;
            border: 1px solid #60a5fa;
            padding: 1rem;
            border-radius: 8px;
            margin: 2rem 0;
        }
        
        code {
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌟 Work Place Truth Installation Check</h1>
        <p class="subtitle">Verifying system requirements and configuration</p>
        
        <?php
        $errors = 0;
        $warnings = 0;
        
        // Check PHP version
        $php_version = phpversion();
        $php_ok = version_compare($php_version, '7.4.0', '>=');
        ?>
        
        <div class="check-item <?php echo $php_ok ? 'success' : 'error'; ?>">
            <span class="icon"><?php echo $php_ok ? '✅' : '❌'; ?></span>
            <div>
                <strong>PHP Version</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    Current: <?php echo $php_version; ?> 
                    <?php echo $php_ok ? '(OK)' : '(Need 7.4 or higher)'; ?>
                </div>
            </div>
        </div>
        <?php if (!$php_ok) $errors++; ?>
        
        <?php
        // Check database connection
        require_once 'includes/config.php';
        $db_ok = $conn && mysqli_ping($conn);
        ?>
        
        <div class="check-item <?php echo $db_ok ? 'success' : 'error'; ?>">
            <span class="icon"><?php echo $db_ok ? '✅' : '❌'; ?></span>
            <div>
                <strong>Database Connection</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    <?php 
                    if ($db_ok) {
                        echo 'Connected to: ' . DB_NAME;
                    } else {
                        echo 'Failed to connect. Check config.php credentials.';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php if (!$db_ok) $errors++; ?>
        
        <?php
        // Check if tables exist
        $tables_ok = false;
        if ($db_ok) {
            $result = mysqli_query($conn, "SHOW TABLES LIKE 'companies'");
            $tables_ok = mysqli_num_rows($result) > 0;
        }
        ?>
        
        <div class="check-item <?php echo $tables_ok ? 'success' : 'error'; ?>">
            <span class="icon"><?php echo $tables_ok ? '✅' : '❌'; ?></span>
            <div>
                <strong>Database Tables</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    <?php 
                    if ($tables_ok) {
                        echo 'All required tables found';
                    } else {
                        echo 'Tables not found. Please import database.sql';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php if (!$tables_ok) $errors++; ?>
        
        <?php
        // Check sample data
        $sample_data = false;
        if ($tables_ok) {
            $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM companies");
            $row = mysqli_fetch_assoc($result);
            $sample_data = $row['count'] > 0;
        }
        ?>
        
        <div class="check-item <?php echo $sample_data ? 'success' : 'warning'; ?>">
            <span class="icon"><?php echo $sample_data ? '✅' : '⚠️'; ?></span>
            <div>
                <strong>Sample Data</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    <?php 
                    if ($sample_data) {
                        $result = mysqli_query($conn, "SELECT COUNT(*) as companies FROM companies");
                        $companies = mysqli_fetch_assoc($result)['companies'];
                        $result = mysqli_query($conn, "SELECT COUNT(*) as reviews FROM reviews");
                        $reviews = mysqli_fetch_assoc($result)['reviews'];
                        echo "$companies companies, $reviews reviews";
                    } else {
                        echo 'No sample data found (Optional)';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php if (!$sample_data) $warnings++; ?>
        
        <?php
        // Check uploads directory
        $uploads_ok = is_dir('uploads/logos') && is_writable('uploads/logos');
        ?>
        
        <div class="check-item <?php echo $uploads_ok ? 'success' : 'error'; ?>">
            <span class="icon"><?php echo $uploads_ok ? '✅' : '❌'; ?></span>
            <div>
                <strong>Uploads Directory</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    <?php 
                    if ($uploads_ok) {
                        echo 'uploads/logos/ is writable';
                    } else {
                        echo 'uploads/logos/ not writable. Check permissions.';
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php if (!$uploads_ok) $errors++; ?>
        
        <?php
        // Check required PHP extensions
        $mysqli_ok = extension_loaded('mysqli');
        $gd_ok = extension_loaded('gd');
        $extensions_ok = $mysqli_ok && $gd_ok;
        ?>
        
        <div class="check-item <?php echo $extensions_ok ? 'success' : 'error'; ?>">
            <span class="icon"><?php echo $extensions_ok ? '✅' : '❌'; ?></span>
            <div>
                <strong>PHP Extensions</strong>
                <div style="color: #5f6368; font-size: 0.875rem;">
                    MySQLi: <?php echo $mysqli_ok ? 'Installed' : 'Missing'; ?>, 
                    GD: <?php echo $gd_ok ? 'Installed' : 'Missing'; ?>
                </div>
            </div>
        </div>
        <?php if (!$extensions_ok) $errors++; ?>
        
        <?php if ($errors === 0): ?>
            <div class="info-box">
                <strong>✅ Installation Complete!</strong>
                <p style="margin-top: 0.5rem;">All checks passed. Your Work Place Truth platform is ready to use.</p>
            </div>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="index.php" class="btn">🏠 Go to Homepage</a>
                <a href="admin/login.php" class="btn" style="background: #1861bf;">🔐 Admin Login</a>
            </div>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f9fafb; border-radius: 8px;">
                <strong>Default Admin Credentials:</strong><br>
                Username: <code>admin</code><br>
                Password: <code>password</code>
            </div>
            
        <?php else: ?>
            <div class="info-box" style="background: #fee2e2; border-color: #f87171;">
                <strong>❌ Installation Issues Found</strong>
                <p style="margin-top: 0.5rem;">Please fix the <?php echo $errors; ?> error(s) above before proceeding.</p>
            </div>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f9fafb; border-radius: 8px;">
                <strong>Quick Fixes:</strong>
                <ul style="margin-left: 1.5rem; margin-top: 0.5rem; line-height: 1.8;">
                    <?php if (!$db_ok): ?>
                        <li>Start MySQL in XAMPP Control Panel</li>
                        <li>Check database credentials in <code>includes/config.php</code></li>
                    <?php endif; ?>
                    <?php if (!$tables_ok): ?>
                        <li>Import <code>database.sql</code> in phpMyAdmin</li>
                    <?php endif; ?>
                    <?php if (!$uploads_ok): ?>
                        <li>Create directory: <code>uploads/logos/</code></li>
                        <li>Set permissions: <code>chmod 755 uploads/logos</code></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <a href="install_check.php" class="btn">🔄 Recheck Installation</a>
        <?php endif; ?>
        
        <?php if ($warnings > 0 && $errors === 0): ?>
            <div style="margin-top: 2rem; padding: 1rem; background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px;">
                <strong>⚠️ <?php echo $warnings; ?> Warning(s)</strong>
                <p style="margin-top: 0.5rem; font-size: 0.875rem;">
                    The platform will work, but consider addressing warnings for full functionality.
                </p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 0.875rem;">
            <p>📖 For detailed instructions, see <strong>SETUP_GUIDE.md</strong></p>
            <p style="margin-top: 0.5rem;">Need help? Check phpMyAdmin and Apache/MySQL status in XAMPP.</p>
        </div>
    </div>
</body>
</html>
