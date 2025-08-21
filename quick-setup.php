<?php
/**
 * Quick Setup - Casino Website
 * Pre-configured for immediate use
 */

// Check if already installed
if (file_exists('config/installed.txt')) {
    die('Casino website is already installed. Remove config/installed.txt to reinstall.');
}

// Auto-install with default settings
try {
    // Database settings
    $db_host = 'localhost';
    $db_port = '3307';
    $db_name = 'casino_db';
    $db_user = 'root';
    $db_pass = '';
    
    // Admin settings
    $admin_username = 'admin';
    $admin_email = 'admin@casino.com';
    $admin_password = 'admin123';
    
    // Site settings
    $site_name = 'Crypto Casino';
    $site_url = 'http://localhost/casino-website';
    
    // Test database connection
    $dsn = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$db_name}`");
    
    // Read and execute schema
    $schema = file_get_contents('database/schema.sql');
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    // Update admin user
    $admin_password_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE admins SET username = ?, email = ?, password_hash = ? WHERE id = 1");
    $stmt->execute([$admin_username, $admin_email, $admin_password_hash]);
    
    // Update site settings
    $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE `key` = 'site_name'");
    $stmt->execute([$site_name]);
    
    // Create installed file
    file_put_contents('config/installed.txt', date('Y-m-d H:i:s'));
    
    echo "✅ Casino website installed successfully!\n";
    echo "🌐 Website: http://localhost/casino-website/\n";
    echo "👤 Admin Panel: http://localhost/casino-website/admin/\n";
    echo "🔑 Admin Login: admin / admin123\n";
    echo "⚠️  Please change admin password after first login!\n";
    echo "🗑️  Delete this file (quick-setup.php) for security\n";
    
} catch (Exception $e) {
    die("❌ Installation failed: " . $e->getMessage());
}
?> 