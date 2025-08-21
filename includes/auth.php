<?php
/**
 * Authentication System
 * Casino Website
 */

// Use absolute path to ensure it works from any directory
$config_path = dirname(__DIR__) . '/config/database.php';
require_once $config_path;

class Auth {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getDBConnection();
    }
    
    /**
     * Register a new user
     */
    public function register($username, $email, $password, $first_name = '', $last_name = '') {
        try {
            // Validate input
            if (empty($username) || empty($email) || empty($password)) {
                return ['success' => false, 'message' => 'All fields are required'];
            }
            
            if (strlen($username) < 3 || strlen($username) > 20) {
                return ['success' => false, 'message' => 'Username must be 3-20 characters'];
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email format'];
            }
            
            if (strlen($password) < 6) {
                return ['success' => false, 'message' => 'Password must be at least 6 characters'];
            }
            
            // Check if username exists
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Username already exists'];
            }
            
            // Check if email exists
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Email already registered'];
            }
            
            // Generate referral code
            $referral_code = $this->generateReferralCode();
            
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => HASH_COST]);
            
            // Insert user
            $stmt = $this->pdo->prepare("
                INSERT INTO users (username, email, password_hash, first_name, last_name, referral_code) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$username, $email, $password_hash, $first_name, $last_name, $referral_code]);
            $user_id = $this->pdo->lastInsertId();
            
            // Create welcome notification
            $this->createNotification($user_id, 'Welcome!', 'Welcome to our casino! Enjoy your gaming experience.');
            
            return ['success' => true, 'message' => 'Registration successful', 'user_id' => $user_id];
            
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        try {
            // Get user by username or email
            $stmt = $this->pdo->prepare("
                SELECT id, username, email, password_hash, balance, status, vip_level 
                FROM users 
                WHERE username = ? OR email = ?
            ");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Account is ' . $user['status']];
            }
            
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            // Update last login
            $stmt = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Create session
            $session_token = $this->createSession($user['id']);
            
            // Store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['balance'] = $user['balance'];
            $_SESSION['vip_level'] = $user['vip_level'];
            $_SESSION['session_token'] = $session_token;
            
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed. Please try again.'];
        }
    }
    
    /**
     * Admin login
     */
    public function adminLogin($username, $password) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, username, email, password_hash, role, status 
                FROM admins 
                WHERE username = ? OR email = ?
            ");
            $stmt->execute([$username, $username]);
            $admin = $stmt->fetch();
            
            if (!$admin) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            if ($admin['status'] !== 'active') {
                return ['success' => false, 'message' => 'Account is ' . $admin['status']];
            }
            
            if (!password_verify($password, $admin['password_hash'])) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }
            
            // Update last login
            $stmt = $this->pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$admin['id']]);
            
            // Store admin data in session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            
            return ['success' => true, 'message' => 'Login successful', 'admin' => $admin];
            
        } catch (Exception $e) {
            error_log("Admin login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed. Please try again.'];
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        // Remove session token
        if (isset($_SESSION['session_token'])) {
            $stmt = $this->pdo->prepare("UPDATE user_sessions SET is_active = 0 WHERE session_token = ?");
            $stmt->execute([$_SESSION['session_token']]);
        }
        
        // Clear session
        session_destroy();
        
        return ['success' => true, 'message' => 'Logout successful'];
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Check if admin is logged in
     */
    public function isAdminLoggedIn() {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }
    
    /**
     * Get current user data
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, username, email, first_name, last_name, balance, bonus_balance, 
                       total_deposited, total_withdrawn, total_wagered, total_won, 
                       referral_code, referred_by, vip_level, vip_points, kyc_status, 
                       two_factor_enabled, status, last_login, created_at
                FROM users 
                WHERE id = ?
            ");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
            
        } catch (Exception $e) {
            error_log("Get current user error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update user balance
     */
    public function updateBalance($user_id, $amount, $type = 'add') {
        try {
            if ($type === 'add') {
                $stmt = $this->pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            } else {
                $stmt = $this->pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
            }
            
            $stmt->execute([$amount, $user_id]);
            
            // Update session balance
            if ($this->isLoggedIn() && $_SESSION['user_id'] == $user_id) {
                if ($type === 'add') {
                    $_SESSION['balance'] += $amount;
                } else {
                    $_SESSION['balance'] -= $amount;
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Update balance error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create user session
     */
    private function createSession($user_id) {
        try {
            $session_token = bin2hex(random_bytes(32));
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            
            $stmt = $this->pdo->prepare("
                INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $session_token, $ip_address, $user_agent]);
            
            return $session_token;
            
        } catch (Exception $e) {
            error_log("Create session error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Generate referral code
     */
    private function generateReferralCode() {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        
        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
            $stmt->execute([$code]);
        } while ($stmt->fetch());
        
        return $code;
    }
    
    /**
     * Create notification
     */
    private function createNotification($user_id, $title, $message, $type = 'info') {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO notifications (user_id, title, message, type) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $title, $message, $type]);
            
        } catch (Exception $e) {
            error_log("Create notification error: " . $e->getMessage());
        }
    }
    
    /**
     * Validate session token
     */
    public function validateSession($session_token) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT user_id FROM user_sessions 
                WHERE session_token = ? AND is_active = 1 
                AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)
            ");
            $stmt->execute([$session_token, SESSION_LIFETIME]);
            return $stmt->fetch();
            
        } catch (Exception $e) {
            error_log("Validate session error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Enable/disable 2FA
     */
    public function toggle2FA($user_id, $enable = true) {
        try {
            if ($enable) {
                $secret = $this->generate2FASecret();
                $stmt = $this->pdo->prepare("
                    UPDATE users SET two_factor_enabled = 1, two_factor_secret = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$secret, $user_id]);
                return $secret;
            } else {
                $stmt = $this->pdo->prepare("
                    UPDATE users SET two_factor_enabled = 0, two_factor_secret = NULL 
                    WHERE id = ?
                ");
                $stmt->execute([$user_id]);
                return true;
            }
            
        } catch (Exception $e) {
            error_log("Toggle 2FA error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate 2FA secret
     */
    private function generate2FASecret() {
        return bin2hex(random_bytes(16));
    }
    
    /**
     * Verify 2FA code
     */
    public function verify2FA($user_id, $code) {
        try {
            $stmt = $this->pdo->prepare("SELECT two_factor_secret FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if (!$user || !$user['two_factor_secret']) {
                return false;
            }
            
            // Simple 2FA verification (in production, use proper TOTP library)
            $expected_code = substr(md5($user['two_factor_secret'] . time()), 0, 6);
            return $code === $expected_code;
            
        } catch (Exception $e) {
            error_log("Verify 2FA error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user referrals
     */
    public function getUserReferrals($user_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, username, created_at, total_deposited 
                FROM users 
                WHERE referred_by = (SELECT referral_code FROM users WHERE id = ?)
            ");
            $stmt->execute([$user_id]);
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Get user referrals error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get user notifications
     */
    public function getUserNotifications($user_id, $limit = 10) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, title, message, type, is_read, created_at 
                FROM notifications 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?
            ");
            $stmt->execute([$user_id, $limit]);
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Get user notifications error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Mark notification as read
     */
    public function markNotificationRead($notification_id, $user_id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE notifications 
                SET is_read = 1 
                WHERE id = ? AND user_id = ?
            ");
            return $stmt->execute([$notification_id, $user_id]);
            
        } catch (Exception $e) {
            error_log("Mark notification read error: " . $e->getMessage());
            return false;
        }
    }
}

// Initialize auth
$auth = new Auth();

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = [];
    
    switch ($_POST['action']) {
        case 'register':
            $response = $auth->register(
                $_POST['username'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['first_name'] ?? '',
                $_POST['last_name'] ?? ''
            );
            break;
            
        case 'login':
            $response = $auth->login(
                $_POST['username'] ?? '',
                $_POST['password'] ?? ''
            );
            break;
            
        case 'admin_login':
            $response = $auth->adminLogin(
                $_POST['username'] ?? '',
                $_POST['password'] ?? ''
            );
            break;
            
        case 'logout':
            $response = $auth->logout();
            break;
    }
    
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?> 