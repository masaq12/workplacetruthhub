<?php
require_once '../includes/config.php';

session_destroy();
logActivity('Admin Logout', 'User logged out');
redirect(SITE_URL . '/admin/login.php');
?>
