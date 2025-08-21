<?php
/**
 * Casino Website Deployment Script
 * Prepare the website for production deployment
 */

// Check if running in production mode
$is_production = $_SERVER['HTTP_HOST'] !== 'localhost' && $_SERVER['HTTP_HOST'] !== '127.0.0.1';

if ($is_production) {
    // Production settings
    ini_set('display_errors', 0);
    error_reporting(0);
} else {
    // Development settings
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

// Security headers
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com; style-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com; img-src \'self\' data: https:; font-src \'self\' https://cdnjs.cloudflare.com;');

// Force HTTPS in production
if ($is_production && !isset($_SERVER['HTTPS'])) {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}

// Include configuration
require_once 'config/database.php';

// Check if maintenance mode is enabled
if (getSetting('maintenance_mode', '0') == '1' && !isset($_SESSION['admin_id'])) {
    $maintenance_message = getSetting('maintenance_message', 'Site is under maintenance. Please try again later.');
    include 'includes/maintenance.php';
    exit;
}

// Rate limiting
session_start();
$rate_limit_key = 'rate_limit_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$current_time = time();
$rate_limit_window = 60; // 1 minute
$max_requests = 100; // Max requests per minute

if (isset($_SESSION[$rate_limit_key])) {
    $requests = $_SESSION[$rate_limit_key];
    
    // Clean old requests
    $requests = array_filter($requests, function($time) use ($current_time, $rate_limit_window) {
        return $time > ($current_time - $rate_limit_window);
    });
    
    if (count($requests) >= $max_requests) {
        http_response_code(429);
        die('Too many requests. Please try again later.');
    }
    
    $requests[] = $current_time;
} else {
    $requests = [$current_time];
}

$_SESSION[$rate_limit_key] = $requests;

// Load the appropriate page
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);
$path = trim($path, '/');

// Remove base path if needed
$base_path = 'casino-website';
if (strpos($path, $base_path) === 0) {
    $path = substr($path, strlen($base_path));
}
$path = trim($path, '/');

// Route to appropriate file
if (empty($path)) {
    include 'index.php';
} elseif (file_exists($path . '.php')) {
    include $path . '.php';
} elseif (file_exists($path . '/index.php')) {
    include $path . '/index.php';
} else {
    // 404 page
    http_response_code(404);
    include 'includes/404.php';
}
?> 