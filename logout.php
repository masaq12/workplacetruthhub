<?php
require_once 'includes/config.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

logActivity('User Logout', 'User logged out');
redirect(SITE_URL . '/index.php');
?>
