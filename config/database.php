<?php
/**
 * Database Configuration
 * Casino Website
 */

// Database settings
define('DB_HOST', 'localhost');
define('DB_PORT', '3307');
define('DB_NAME', 'casino_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site settings
define('SITE_URL', 'http://localhost/casino-website');
define('SITE_NAME', 'Crypto Casino');
define('SITE_DESCRIPTION', 'Professional online casino with crypto payments');

// Security settings
define('JWT_SECRET', 'your-super-secret-jwt-key-change-this-in-production');
define('ENCRYPTION_KEY', 'your-32-character-encryption-key-here');
define('HASH_COST', 12);

// Crypto settings
define('CRYPTO_NETWORK', 'testnet'); // testnet or mainnet
define('BITCOIN_RPC_HOST', 'localhost');
define('BITCOIN_RPC_PORT', '8332');
define('BITCOIN_RPC_USER', 'your-rpc-username');
define('BITCOIN_RPC_PASS', 'your-rpc-password');

// Payment settings
define('MIN_DEPOSIT', 0.0001);
define('MAX_DEPOSIT', 10);
define('MIN_WITHDRAWAL', 0.001);
define('MAX_WITHDRAWAL', 5);
define('WITHDRAWAL_FEE', 0.0001);

// Game settings
define('HOUSE_EDGE', 0.01); // 1%
define('MIN_BET', 0.00000001);
define('MAX_BET', 1000);

// Session settings
define('SESSION_LIFETIME', 86400); // 24 hours
define('SESSION_NAME', 'casino_session');

// File upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Email settings (for notifications)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@casino.com');

// API settings
define('API_RATE_LIMIT', 100); // requests per minute
define('API_KEY_LENGTH', 32);

// Chat settings
define('CHAT_MESSAGE_LIMIT', 200);
define('CHAT_RATE_LIMIT', 5); // messages per minute

// VIP settings
define('VIP_ENABLED', true);
define('REFERRAL_BONUS', 0.1); // 10%

// Maintenance settings
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'Site is under maintenance. Please try again later.');

// Development settings
define('DEBUG_MODE', true);
define('LOG_LEVEL', 'debug'); // debug, info, warning, error

// Timezone
date_default_timezone_set('UTC');

// Error reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Database connection function
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die("Database connection failed: " . $e->getMessage());
        } else {
            die("Database connection failed. Please try again later.");
        }
    }
}

// Helper function to get setting value
function getSetting($key, $default = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Helper function to update setting value
function updateSetting($key, $value) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO settings (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (Exception $e) {
        return false;
    }
}
?> 