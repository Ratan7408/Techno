<?php
/**
 * Casino Website Setup Script
 * Initialize database and create admin user
 */

// Check if already installed
if (file_exists('config/installed.txt')) {
    die('Casino website is already installed. Remove config/installed.txt to reinstall.');
}

// Include configuration
require_once 'config/database.php';

$errors = [];
$success = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_port = $_POST['db_port'] ?? '3306';
    $db_name = $_POST['db_name'] ?? 'casino_db';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    
    $admin_username = $_POST['admin_username'] ?? '';
    $admin_email = $_POST['admin_email'] ?? '';
    $admin_password = $_POST['admin_password'] ?? '';
    
    $site_name = $_POST['site_name'] ?? 'Crypto Casino';
    $site_url = $_POST['site_url'] ?? 'http://localhost/casino-website';
    
    // Validate input
    if (empty($admin_username) || empty($admin_email) || empty($admin_password)) {
        $errors[] = 'All admin fields are required';
    }
    
    if (strlen($admin_password) < 6) {
        $errors[] = 'Admin password must be at least 6 characters';
    }
    
    if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid admin email format';
    }
    
    if (empty($errors)) {
        try {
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
            
            $success[] = 'Casino website installed successfully!';
            $success[] = 'Admin login: ' . $admin_username;
            $success[] = 'Please delete setup.php for security';
            
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casino Website Setup</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        
        .setup-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 3rem;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }
        
        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .setup-header i {
            font-size: 3rem;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .setup-header h2 {
            color: #fff;
            font-weight: bold;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .form-label {
            color: #ffd700;
            font-weight: bold;
        }
        
        .btn-setup {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-setup:hover {
            background: linear-gradient(45deg, #ffed4e, #ffd700);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #51cf66;
        }
        
        .requirements {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        
        .requirement-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            color: #fff;
        }
        
        .requirement-item i {
            color: #28a745;
        }
        
        .requirement-item.failed i {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <i class="fas fa-dice"></i>
            <h2>Casino Website Setup</h2>
            <p class="text-light">Complete installation and configuration</p>
        </div>

        <!-- System Requirements -->
        <div class="requirements">
            <h5 class="text-warning mb-3">System Requirements</h5>
            <div class="requirement-item <?php echo version_compare(PHP_VERSION, '8.0.0', '>=') ? '' : 'failed'; ?>">
                <span>PHP 8.0+</span>
                <i class="fas fa-<?php echo version_compare(PHP_VERSION, '8.0.0', '>=') ? 'check' : 'times'; ?>"></i>
            </div>
            <div class="requirement-item <?php echo extension_loaded('pdo_mysql') ? '' : 'failed'; ?>">
                <span>PDO MySQL Extension</span>
                <i class="fas fa-<?php echo extension_loaded('pdo_mysql') ? 'check' : 'times'; ?>"></i>
            </div>
            <div class="requirement-item <?php echo extension_loaded('json') ? '' : 'failed'; ?>">
                <span>JSON Extension</span>
                <i class="fas fa-<?php echo extension_loaded('json') ? 'check' : 'times'; ?>"></i>
            </div>
            <div class="requirement-item <?php echo is_writable('config') ? '' : 'failed'; ?>">
                <span>Config Directory Writable</span>
                <i class="fas fa-<?php echo is_writable('config') ? 'check' : 'times'; ?>"></i>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Installation Errors:</h6>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <h6><i class="fas fa-check-circle me-2"></i>Installation Successful!</h6>
                <ul class="mb-0">
                    <?php foreach ($success as $msg): ?>
                        <li><?php echo htmlspecialchars($msg); ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-3">
                    <a href="admin/" class="btn btn-success me-2">
                        <i class="fas fa-cog me-2"></i>Go to Admin Panel
                    </a>
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Go to Website
                    </a>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <h5 class="text-warning mb-3">Database Configuration</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Database Host</label>
                        <input type="text" 
                               class="form-control" 
                               name="db_host" 
                               value="<?php echo htmlspecialchars($_POST['db_host'] ?? 'localhost'); ?>"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Database Port</label>
                        <input type="text" 
                               class="form-control" 
                               name="db_port" 
                               value="<?php echo htmlspecialchars($_POST['db_port'] ?? '3306'); ?>"
                               required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Database Name</label>
                        <input type="text" 
                               class="form-control" 
                               name="db_name" 
                               value="<?php echo htmlspecialchars($_POST['db_name'] ?? 'casino_db'); ?>"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Database User</label>
                        <input type="text" 
                               class="form-control" 
                               name="db_user" 
                               value="<?php echo htmlspecialchars($_POST['db_user'] ?? 'root'); ?>"
                               required>
                    </div>
                </div>
                
                <label class="form-label">Database Password</label>
                <input type="password" 
                       class="form-control" 
                       name="db_pass" 
                       value="<?php echo htmlspecialchars($_POST['db_pass'] ?? ''); ?>">
                
                <h5 class="text-warning mb-3 mt-4">Admin Account</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Admin Username</label>
                        <input type="text" 
                               class="form-control" 
                               name="admin_username" 
                               value="<?php echo htmlspecialchars($_POST['admin_username'] ?? ''); ?>"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Admin Email</label>
                        <input type="email" 
                               class="form-control" 
                               name="admin_email" 
                               value="<?php echo htmlspecialchars($_POST['admin_email'] ?? ''); ?>"
                               required>
                    </div>
                </div>
                
                <label class="form-label">Admin Password</label>
                <input type="password" 
                       class="form-control" 
                       name="admin_password" 
                       required>
                
                <h5 class="text-warning mb-3 mt-4">Site Configuration</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Site Name</label>
                        <input type="text" 
                               class="form-control" 
                               name="site_name" 
                               value="<?php echo htmlspecialchars($_POST['site_name'] ?? 'Crypto Casino'); ?>"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Site URL</label>
                        <input type="url" 
                               class="form-control" 
                               name="site_url" 
                               value="<?php echo htmlspecialchars($_POST['site_url'] ?? 'http://localhost/casino-website'); ?>"
                               required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-setup">
                    <i class="fas fa-rocket me-2"></i>Install Casino Website
                </button>
            </form>
        <?php endif; ?>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html> 