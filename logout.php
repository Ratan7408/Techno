<?php
/**
 * Logout Page
 * Casino Website
 */

session_start();

// Clear all session data
session_destroy();

// Redirect to home page
header('Location: index.php');
exit;
?> 