<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Work Place Truth Reviews</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E⭐%3C/text%3E%3C/svg%3E">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Work Place Truth
            </a>
            
            <div class="search-container">
                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <input type="text" id="searchBox" class="search-box" placeholder="Search companies...">
                <div id="searchSuggestions" class="search-suggestions"></div>
            </div>
            
            <ul class="nav-links">
                <li><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/companies.php">Companies</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/my-favorites.php">My Favorites</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/my-bookmarks.php">Bookmarks</a></li>
                    <li style="color: #0caa41; font-weight: 600;">Hi, <?php echo htmlspecialchars(getUserName()); ?>!</li>
                    <li><a href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo SITE_URL; ?>/login.php">Login</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/register.php">Sign Up</a></li>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php" style="background: #0caa41; color: white; padding: 0.5rem 1rem; border-radius: 6px;">Admin</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    
    <main>
