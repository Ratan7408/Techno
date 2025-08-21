<?php
/**
 * Production Configuration
 * Casino Website - Production Settings
 */

// Production database settings
define('PROD_DB_HOST', 'your-production-db-host');
define('PROD_DB_PORT', '3306');
define('PROD_DB_NAME', 'casino_production');
define('PROD_DB_USER', 'your-production-db-user');
define('PROD_DB_PASS', 'your-production-db-password');

// Production site settings
define('PROD_SITE_URL', 'https://your-casino-domain.com');
define('PROD_SITE_NAME', 'Your Casino Name');

// Production security settings
define('PROD_JWT_SECRET', 'your-super-secret-jwt-key-change-this-in-production');
define('PROD_ENCRYPTION_KEY', 'your-32-character-encryption-key-here');

// Production crypto settings
define('PROD_CRYPTO_NETWORK', 'mainnet');
define('PROD_BITCOIN_RPC_HOST', 'your-bitcoin-node-host');
define('PROD_BITCOIN_RPC_PORT', '8332');
define('PROD_BITCOIN_RPC_USER', 'your-bitcoin-rpc-username');
define('PROD_BITCOIN_RPC_PASS', 'your-bitcoin-rpc-password');

// Production email settings
define('PROD_SMTP_HOST', 'smtp.your-domain.com');
define('PROD_SMTP_PORT', '587');
define('PROD_SMTP_USER', 'noreply@your-domain.com');
define('PROD_SMTP_PASS', 'your-smtp-password');
define('PROD_SMTP_FROM', 'noreply@your-domain.com');

// Production payment settings
define('PROD_MIN_DEPOSIT', 0.0001);
define('PROD_MAX_DEPOSIT', 10);
define('PROD_MIN_WITHDRAWAL', 0.001);
define('PROD_MAX_WITHDRAWAL', 5);
define('PROD_WITHDRAWAL_FEE', 0.0001);

// Production game settings
define('PROD_HOUSE_EDGE', 0.01);
define('PROD_MIN_BET', 0.00000001);
define('PROD_MAX_BET', 1000);

// Production API settings
define('PROD_API_RATE_LIMIT', 50);
define('PROD_API_KEY_LENGTH', 32);

// Production chat settings
define('PROD_CHAT_MESSAGE_LIMIT', 200);
define('PROD_CHAT_RATE_LIMIT', 3);

// Production VIP settings
define('PROD_VIP_ENABLED', true);
define('PROD_REFERRAL_BONUS', 0.1);

// Production maintenance settings
define('PROD_MAINTENANCE_MODE', false);
define('PROD_MAINTENANCE_MESSAGE', 'Site is under maintenance. Please try again later.');

// Production development settings
define('PROD_DEBUG_MODE', false);
define('PROD_LOG_LEVEL', 'error');

// SSL Certificate settings
define('PROD_SSL_CERT_PATH', '/path/to/ssl/certificate.crt');
define('PROD_SSL_KEY_PATH', '/path/to/ssl/private.key');

// Backup settings
define('PROD_BACKUP_ENABLED', true);
define('PROD_BACKUP_PATH', '/backups/casino/');
define('PROD_BACKUP_RETENTION', 30); // days

// Monitoring settings
define('PROD_MONITORING_ENABLED', true);
define('PROD_MONITORING_EMAIL', 'admin@your-domain.com');

// CDN settings
define('PROD_CDN_ENABLED', true);
define('PROD_CDN_URL', 'https://cdn.your-domain.com');

// Cache settings
define('PROD_CACHE_ENABLED', true);
define('PROD_CACHE_PATH', '/cache/casino/');
define('PROD_CACHE_TTL', 3600); // seconds

// Session settings
define('PROD_SESSION_LIFETIME', 86400);
define('PROD_SESSION_NAME', 'casino_session');

// File upload settings
define('PROD_MAX_FILE_SIZE', 5242880);
define('PROD_ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Timezone
date_default_timezone_set('UTC');

// Error reporting for production
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/logs/casino/error.log');

// Security headers
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// Content Security Policy
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; img-src 'self' data: https:; font-src 'self' https://cdnjs.cloudflare.com; connect-src 'self' https://api.coingecko.com;");

// Force HTTPS
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}

// Database connection function for production
function getProductionDBConnection() {
    try {
        $dsn = "mysql:host=" . PROD_DB_HOST . ";port=" . PROD_DB_PORT . ";dbname=" . PROD_DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, PROD_DB_USER, PROD_DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Production database connection failed: " . $e->getMessage());
        die("Database connection failed. Please try again later.");
    }
}

// Production logging function
function logProductionError($message, $level = 'ERROR') {
    if (PROD_DEBUG_MODE) {
        error_log("[" . date('Y-m-d H:i:s') . "] [{$level}] {$message}");
    }
}

// Production cache function
function getProductionCache($key) {
    if (!PROD_CACHE_ENABLED) return false;
    
    $cache_file = PROD_CACHE_PATH . md5($key) . '.cache';
    
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < PROD_CACHE_TTL) {
        return unserialize(file_get_contents($cache_file));
    }
    
    return false;
}

function setProductionCache($key, $data) {
    if (!PROD_CACHE_ENABLED) return false;
    
    $cache_file = PROD_CACHE_PATH . md5($key) . '.cache';
    return file_put_contents($cache_file, serialize($data));
}

// Production backup function
function createProductionBackup() {
    if (!PROD_BACKUP_ENABLED) return false;
    
    $backup_file = PROD_BACKUP_PATH . 'casino_backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    $command = "mysqldump -h " . PROD_DB_HOST . " -P " . PROD_DB_PORT . " -u " . PROD_DB_USER . " -p" . PROD_DB_PASS . " " . PROD_DB_NAME . " > " . $backup_file;
    
    exec($command, $output, $return_var);
    
    if ($return_var === 0) {
        // Clean old backups
        $files = glob(PROD_BACKUP_PATH . 'casino_backup_*.sql');
        $now = time();
        
        foreach ($files as $file) {
            if (is_file($file)) {
                if ($now - filemtime($file) >= PROD_BACKUP_RETENTION * 24 * 60 * 60) {
                    unlink($file);
                }
            }
        }
        
        return true;
    }
    
    return false;
}

// Production monitoring function
function sendProductionAlert($message, $level = 'WARNING') {
    if (PROD_MONITORING_ENABLED) {
        $subject = "[{$level}] Casino Website Alert";
        $headers = "From: " . PROD_SMTP_FROM . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        mail(PROD_MONITORING_EMAIL, $subject, $message, $headers);
    }
}

// Auto-backup every 24 hours
if (PROD_BACKUP_ENABLED) {
    $last_backup_file = PROD_BACKUP_PATH . 'last_backup.txt';
    
    if (!file_exists($last_backup_file) || (time() - filemtime($last_backup_file)) >= 24 * 60 * 60) {
        if (createProductionBackup()) {
            file_put_contents($last_backup_file, date('Y-m-d H:i:s'));
        }
    }
}
?> 