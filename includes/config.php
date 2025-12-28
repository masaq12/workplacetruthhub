<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'glassdoor_reviews');

// Admin Credentials
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); // password: password

// Site Configuration
define('SITE_URL', 'http://localhost/glassdoor');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('ITEMS_PER_PAGE', 10);

// Database Connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper Functions
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

function getUserId() {
    return isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
}

function getUserName() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function getSentimentColor($sentiment) {
    switch(strtolower($sentiment)) {
        case 'happy':
            return '#10b981'; // Green
        case 'sad':
            return '#ef4444'; // Red
        case 'neutral':
            return '#6b7280'; // Grey
        default:
            return '#6b7280';
    }
}

function getSentimentBadge($sentiment) {
    $color = getSentimentColor($sentiment);
    $text = ucfirst($sentiment);
    return "<span class='sentiment-badge' style='background: {$color};'>{$text}</span>";
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return "just now";
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . " minute" . ($mins > 1 ? "s" : "") . " ago";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
    } elseif ($diff < 2592000) {
        $days = floor($diff / 86400);
        return $days . " day" . ($days > 1 ? "s" : "") . " ago";
    } elseif ($diff < 31536000) {
        $months = floor($diff / 2592000);
        return $months . " month" . ($months > 1 ? "s" : "") . " ago";
    } else {
        $years = floor($diff / 31536000);
        return $years . " year" . ($years > 1 ? "s" : "") . " ago";
    }
}

function getStarRating($rating, $size = 'medium') {
    $stars = '';
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    
    $sizeClass = $size === 'large' ? 'star-large' : ($size === 'small' ? 'star-small' : '');
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $fullStars) {
            $stars .= "<span class='star filled {$sizeClass}'>★</span>";
        } elseif ($i == $fullStars + 1 && $halfStar) {
            $stars .= "<span class='star half {$sizeClass}'>★</span>";
        } else {
            $stars .= "<span class='star {$sizeClass}'>★</span>";
        }
    }
    
    return $stars;
}

function logActivity($action, $details = '') {
    global $conn;
    $user = isAdmin() ? 'Admin' : 'Guest';
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $stmt = mysqli_prepare($conn, "INSERT INTO activity_logs (user, action, details, ip_address) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $user, $action, $details, $ip);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>
