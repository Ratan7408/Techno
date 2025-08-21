<?php
/**
 * User Profile Page
 * Casino Website
 */

session_start();
require_once __DIR__ . '/includes/auth.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = $auth->getCurrentUser();
$pdo = getDBConnection();

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$user_data = $stmt->fetch();

$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $country = $_POST['country'] ?? '';
    
    // Update profile
    $stmt = $pdo->prepare("
        UPDATE users 
        SET first_name = ?, last_name = ?, email = ?, phone = ?, country = ? 
        WHERE id = ?
    ");
    
    if ($stmt->execute([$first_name, $last_name, $email, $phone, $country, $user['id']])) {
        $success = 'Profile updated successfully!';
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $user_data = $stmt->fetch();
    } else {
        $error = 'Failed to update profile. Please try again.';
    }
}

// Helper function to check if table exists
function tableExists($pdo, $table) {
    try {
        $stmt = $pdo->prepare("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ? LIMIT 1");
        $stmt->execute([$table]);
        return (bool) $stmt->fetchColumn();
    } catch (Exception $e) {
        return false;
    }
}

// Get user statistics
$stats = ['total_bets' => 0, 'total_wagered' => 0, 'total_won' => 0, 'total_lost' => 0];
if (tableExists($pdo, 'bets')) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_bets,
            SUM(bet_amount) as total_wagered,
            SUM(CASE WHEN result = 'win' THEN win_amount ELSE 0 END) as total_won,
            SUM(CASE WHEN result = 'loss' THEN bet_amount ELSE 0 END) as total_lost
        FROM bets 
        WHERE user_id = ?
    ");
    $stmt->execute([$user['id']]);
    $stats = $stmt->fetch();
}

// Get recent activity
$recent_activity = [];
if (tableExists($pdo, 'bets') || tableExists($pdo, 'transactions')) {
    $queries = [];
    $params = [];
    
    if (tableExists($pdo, 'bets')) {
        $queries[] = "SELECT 'bet' as type, created_at, bet_amount as amount, result, NULL as currency FROM bets WHERE user_id = ?";
        $params[] = $user['id'];
    }
    
    if (tableExists($pdo, 'transactions')) {
        $queries[] = "SELECT type, created_at, amount, status as result, currency FROM transactions WHERE user_id = ?";
        $params[] = $user['id'];
    }
    
    if (!empty($queries)) {
        $sql = implode(' UNION ALL ', $queries) . ' ORDER BY created_at DESC LIMIT 20';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $recent_activity = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Crypto Casino</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-container {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .profile-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 3rem;
            color: #000;
            font-weight: bold;
        }
        
        .profile-name {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .profile-username {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .stat-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        
        .profile-tabs {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .nav-tabs {
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
            margin-bottom: 2rem;
        }
        
        .nav-tabs .nav-link {
            background: transparent;
            border: none;
            color: #ccc;
            border-radius: 10px 10px 0 0;
            padding: 1rem 2rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link.active {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #000;
            border: none;
        }
        
        .nav-tabs .nav-link:hover {
            color: #ffd700;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            color: var(--text-light);
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .activity-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .activity-info {
            color: var(--text-light);
        }
        
        .activity-amount {
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .activity-time {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        
        .vip-badge {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #000;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-dice me-2"></i>
                Crypto Casino
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="wallet.php">Wallet</a>
                <a class="nav-link active" href="profile.php">Profile</a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>
                        <?php echo htmlspecialchars($user['username']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                        <li><a class="dropdown-item" href="wallet.php">Wallet</a></li>
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="profile-container">
        <div class="container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user_data['first_name'] ?: $user_data['username']); ?></h1>
                <p class="profile-username">@<?php echo htmlspecialchars($user_data['username']); ?></p>
                
                <div class="vip-badge">
                    VIP Level <?php echo $user_data['vip_level']; ?>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo number_format($user_data['balance'], 8); ?></div>
                        <div class="stat-label">Balance (BTC)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $stats['total_bets'] ?? 0; ?></div>
                        <div class="stat-label">Total Bets</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo number_format($stats['total_won'] ?? 0, 8); ?></div>
                        <div class="stat-label">Total Won</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $user_data['vip_points']; ?></div>
                        <div class="stat-label">VIP Points</div>
                    </div>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="profile-tabs">
                <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                            <i class="fas fa-user-edit me-2"></i>
                            Profile
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                            <i class="fas fa-history me-2"></i>
                            Activity
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                            <i class="fas fa-shield-alt me-2"></i>
                            Security
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="profileTabsContent">
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="first_name" value="<?php echo htmlspecialchars($user_data['first_name']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="last_name" value="<?php echo htmlspecialchars($user_data['last_name']); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" name="country" value="<?php echo htmlspecialchars($user_data['country']); ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Update Profile
                            </button>
                        </form>
                    </div>
                    
                    <!-- Activity Tab -->
                    <div class="tab-pane fade" id="activity" role="tabpanel">
                        <h4 class="text-light mb-3">Recent Activity</h4>
                        
                        <?php if (empty($recent_activity)): ?>
                            <p class="text-light">No activity yet.</p>
                        <?php else: ?>
                            <?php foreach ($recent_activity as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-info">
                                        <div class="text-light">
                                            <strong><?php echo ucfirst($activity['type']); ?></strong>
                                            <?php if ($activity['currency']): ?>
                                                (<?php echo strtoupper($activity['currency']); ?>)
                                            <?php endif; ?>
                                        </div>
                                        <div class="activity-time">
                                            <?php echo date('M j, Y H:i', strtotime($activity['created_at'])); ?>
                                        </div>
                                    </div>
                                    <div class="activity-amount">
                                        <?php echo number_format($activity['amount'], 8); ?> BTC
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-lock me-2"></i>
                                            Password
                                        </h5>
                                        <p class="text-light">Change your account password</p>
                                        <button class="btn btn-secondary">
                                            <i class="fas fa-key me-2"></i>
                                            Change Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            Two-Factor Authentication
                                        </h5>
                                        <p class="text-light">Add an extra layer of security</p>
                                        <button class="btn btn-secondary">
                                            <i class="fas fa-shield-alt me-2"></i>
                                            Enable 2FA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Account Actions
                                </h5>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-warning">
                                        <i class="fas fa-download me-2"></i>
                                        Export Data
                                    </button>
                                    <button class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>
                                        Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html> 