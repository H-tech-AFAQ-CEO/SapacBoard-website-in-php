<?php
require_once 'config.php';

// Log the logout if user is logged in
if (isLoggedIn()) {
    logActivity('logout', "تم تسجيل الخروج: {$_SESSION['username']}");
}

// Destroy session
session_destroy();

// Clear session cookie
if (isset($_COOKIE[SESSION_NAME])) {
    setcookie(SESSION_NAME, '', time() - 3600, '/');
}

// Redirect to login page
redirect('login.php');
?>
