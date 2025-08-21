<?php
/**
 * Admin Logout Page
 * Casino Website Admin Panel
 */

session_start();

// Clear all session data
session_destroy();

// Redirect to admin login page
header('Location: login.php');
exit;
?> 