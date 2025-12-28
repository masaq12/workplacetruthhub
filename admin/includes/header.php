<header class="header admin-header">
    <div class="header-content">
        <a href="dashboard.php" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
            Work Place Truth Admin
        </a>
        <nav>
            <ul class="nav-links">
                <li><a href="../index.php" target="_blank">View Site</a></li>
                <li><span style="color: white;">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span></li>
                <li><a href="logout.php" style="color: #ef4444;">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>
