<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix JS Loading Issues - Glassdoor</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; 
            padding: 2rem; 
            background: linear-gradient(135deg, #0caa41 0%, #057a2f 100%);
            min-height: 100vh;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { color: #1d1d1d; margin-bottom: 1rem; font-size: 2.2rem; }
        .subtitle { color: #6b7280; margin-bottom: 2rem; font-size: 1.1rem; }
        .step {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 12px;
            margin: 1.5rem 0;
            border-left: 4px solid #0caa41;
        }
        .step h2 {
            color: #0caa41;
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }
        .step-number {
            display: inline-block;
            background: #0caa41;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            text-align: center;
            line-height: 32px;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        .code-box {
            background: #1f2937;
            color: #10b981;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 1rem 0;
            overflow-x: auto;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #0caa41;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 0.5rem 0.5rem 0.5rem 0;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #0a8f37;
            transform: translateY(-2px);
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .check-result {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            font-weight: 600;
        }
        .check-result.pass { background: #d1fae5; color: #065f46; }
        .check-result.fail { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Fix JavaScript Loading Issues</h1>
        <p class="subtitle">Step-by-step guide to resolve main.js loading problems</p>

        <div class="success">
            <strong>✅ Good News:</strong> All JavaScript functions are present in your main.js file. 
            The issue is that the file isn't loading in your browser.
        </div>

        <div id="quickCheck" style="margin: 2rem 0;">
            <button class="btn" onclick="runQuickCheck()">🔍 Run Quick Diagnostic</button>
            <div id="checkResults"></div>
        </div>

        <div class="step">
            <h2><span class="step-number">1</span> Clear Browser Cache (Most Common Fix)</h2>
            <p style="margin-bottom: 1rem;">Your browser may have cached an old version of the file.</p>
            
            <strong>For Chrome/Edge:</strong>
            <ul style="margin-left: 1.5rem; line-height: 1.8;">
                <li>Press <code>Ctrl + Shift + Delete</code> (Windows) or <code>Cmd + Shift + Delete</code> (Mac)</li>
                <li>Select "Cached images and files"</li>
                <li>Click "Clear data"</li>
                <li>Then press <code>Ctrl + Shift + R</code> to hard refresh</li>
            </ul>
            
            <strong style="display: block; margin-top: 1rem;">For Firefox:</strong>
            <ul style="margin-left: 1.5rem; line-height: 1.8;">
                <li>Press <code>Ctrl + Shift + Delete</code></li>
                <li>Select "Cache"</li>
                <li>Click "Clear Now"</li>
                <li>Then press <code>Ctrl + F5</code> to hard refresh</li>
            </ul>
        </div>

        <div class="step">
            <h2><span class="step-number">2</span> Verify File Path</h2>
            <p style="margin-bottom: 1rem;">Check that your files are in the correct location:</p>
            
            <div class="code-box">
E:\xampp\htdocs\glassdoor\assets\js\main.js     ← Should exist<br>
E:\xampp\htdocs\glassdoor\assets\css\style.css  ← Should exist
            </div>

            <button class="btn" onclick="checkFilePaths()">Check File Paths</button>
            <div id="pathResults"></div>
        </div>

        <div class="step">
            <h2><span class="step-number">3</span> Check config.php SITE_URL</h2>
            <p style="margin-bottom: 1rem;">Verify your SITE_URL matches your actual URL:</p>
            
            <div class="code-box">
<?php
$configPath = __DIR__ . '/includes/config.php';
if (file_exists($configPath)) {
    $configContent = file_get_contents($configPath);
    if (preg_match("/define\('SITE_URL',\s*'([^']+)'/", $configContent, $matches)) {
        $siteUrl = $matches[1];
        echo "Current SITE_URL: <span style='color: #fbbf24;'>{$siteUrl}</span>\n";
        
        $expectedUrl = "http://localhost/glassdoor";
        if ($siteUrl === $expectedUrl) {
            echo "\n<span style='color: #10b981;'>✅ SITE_URL is correct!</span>";
        } else {
            echo "\n<span style='color: #ef4444;'>⚠️ Expected: {$expectedUrl}</span>";
        }
    }
}
?>
            </div>
        </div>

        <div class="step">
            <h2><span class="step-number">4</span> Check Browser Console</h2>
            <p style="margin-bottom: 1rem;">Open Developer Tools to see detailed errors:</p>
            
            <ol style="margin-left: 1.5rem; line-height: 1.8;">
                <li>Press <code>F12</code> to open Developer Tools</li>
                <li>Click the <strong>Console</strong> tab</li>
                <li>Look for red error messages</li>
                <li>Common errors:
                    <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                        <li>"Failed to load resource" → Path is wrong</li>
                        <li>"404 Not Found" → File doesn't exist at that path</li>
                        <li>"Unexpected token" → JavaScript syntax error</li>
                    </ul>
                </li>
            </ol>
        </div>

        <div class="step">
            <h2><span class="step-number">5</span> Test JavaScript Loading</h2>
            <p style="margin-bottom: 1rem;">Click the button below to test if main.js can be loaded:</p>
            
            <button class="btn" onclick="testJSLoad()">🧪 Test JS Loading</button>
            <div id="testResults"></div>
        </div>

        <div class="warning">
            <strong>⚠️ If none of the above works:</strong>
            <ol style="margin-left: 1.5rem; margin-top: 0.5rem; line-height: 1.8;">
                <li>Make sure Apache is running in XAMPP</li>
                <li>Check file permissions (right-click → Properties → ensure not Read-only)</li>
                <li>Try a different browser</li>
                <li>Restart XAMPP completely</li>
            </ol>
        </div>

        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
            <h2 style="margin-bottom: 1rem;">📋 Quick Links</h2>
            <a href="debug.html" class="btn">Open Debug Tool</a>
            <a href="test-features.php" class="btn">Test User Features</a>
            <a href="index.php" class="btn">Back to Home</a>
        </div>
    </div>

    <script>
        function runQuickCheck() {
            const results = document.getElementById('checkResults');
            results.innerHTML = '<p style="margin-top: 1rem;">Running checks...</p>';
            
            setTimeout(() => {
                let html = '<div style="margin-top: 1rem;">';
                
                // Check if on localhost
                const isLocalhost = window.location.hostname === 'localhost';
                html += `<div class="check-result ${isLocalhost ? 'pass' : 'fail'}">
                    ${isLocalhost ? '✅' : '❌'} Hostname: ${window.location.hostname}
                </div>`;
                
                // Check protocol
                const isHTTP = window.location.protocol === 'http:';
                html += `<div class="check-result ${isHTTP ? 'pass' : 'fail'}">
                    ${isHTTP ? '✅' : '❌'} Protocol: ${window.location.protocol}
                </div>`;
                
                // Check if functions exist
                const functionsExist = typeof toggleFavorite !== 'undefined';
                html += `<div class="check-result ${functionsExist ? 'pass' : 'fail'}">
                    ${functionsExist ? '✅' : '❌'} JavaScript Functions: ${functionsExist ? 'Loaded' : 'NOT LOADED'}
                </div>`;
                
                html += '</div>';
                results.innerHTML = html;
                
                if (!functionsExist) {
                    results.innerHTML += `
                        <div class="warning" style="margin-top: 1rem;">
                            <strong>❌ JavaScript not loaded!</strong><br>
                            Follow steps 1-4 above to fix this issue.
                        </div>
                    `;
                } else {
                    results.innerHTML += `
                        <div class="success" style="margin-top: 1rem;">
                            <strong>✅ Everything looks good!</strong><br>
                            Your JavaScript is loading correctly.
                        </div>
                    `;
                }
            }, 500);
        }

        function checkFilePaths() {
            const results = document.getElementById('pathResults');
            results.innerHTML = '<p style="margin-top: 1rem;">Checking paths...</p>';
            
            const jsPath = '/glassdoor/assets/js/main.js';
            const cssPath = '/glassdoor/assets/css/style.css';
            
            Promise.all([
                fetch(jsPath).then(r => ({path: jsPath, ok: r.ok, status: r.status})),
                fetch(cssPath).then(r => ({path: cssPath, ok: r.ok, status: r.status}))
            ]).then(responses => {
                let html = '<div style="margin-top: 1rem;">';
                responses.forEach(res => {
                    html += `<div class="check-result ${res.ok ? 'pass' : 'fail'}">
                        ${res.ok ? '✅' : '❌'} ${res.path} - Status: ${res.status}
                    </div>`;
                });
                html += '</div>';
                results.innerHTML = html;
            });
        }

        function testJSLoad() {
            const results = document.getElementById('testResults');
            results.innerHTML = '<p style="margin-top: 1rem;">Testing...</p>';
            
            const script = document.createElement('script');
            script.src = '/glassdoor/assets/js/main.js?' + Date.now();
            
            script.onload = () => {
                results.innerHTML = `
                    <div class="check-result pass" style="margin-top: 1rem;">
                        ✅ JavaScript loaded successfully!<br>
                        <small>Now refresh your page normally (F5)</small>
                    </div>
                `;
            };
            
            script.onerror = () => {
                results.innerHTML = `
                    <div class="check-result fail" style="margin-top: 1rem;">
                        ❌ Failed to load JavaScript file<br>
                        <small>Check your browser console (F12) for detailed errors</small>
                    </div>
                `;
            };
            
            document.head.appendChild(script);
        }

        // Auto-run quick check on load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(runQuickCheck, 500);
        });
    </script>
</body>
</html>
