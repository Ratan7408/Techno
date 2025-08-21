<?php
/**
 * Admin Panel - Main Dashboard
 * Casino Website
 */

session_start();
// Use absolute path to ensure it works from any directory
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

// Check if admin is logged in
if (!$auth->isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$admin_role = $_SESSION['admin_role'];
$pdo = getDBConnection();

// Get dashboard statistics
$stats = [];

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

// Helper function to safely execute query
function safeQuery($pdo, $query, $default = 0) {
    try {
        $stmt = $pdo->query($query);
        $result = $stmt->fetch();
        return $result ? (is_array($result) ? $result['total'] ?? $default : $result) : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Total users
$stats['total_users'] = safeQuery($pdo, "SELECT COUNT(*) as total FROM users");

// Active users today
$stats['active_users_today'] = safeQuery($pdo, "SELECT COUNT(*) as total FROM users WHERE DATE(last_login) = CURDATE()");

// Total deposits
$stats['total_deposits'] = tableExists($pdo, 'deposits') ? safeQuery($pdo, "SELECT SUM(amount) as total FROM deposits WHERE status = 'completed'") : 0;

// Total withdrawals
$stats['total_withdrawals'] = tableExists($pdo, 'withdrawals') ? safeQuery($pdo, "SELECT SUM(amount) as total FROM withdrawals WHERE status = 'completed'") : 0;

// Total wagered
$stats['total_wagered'] = tableExists($pdo, 'bets') ? safeQuery($pdo, "SELECT SUM(bet_amount) as total FROM bets") : 0;

// Total won
$stats['total_won'] = tableExists($pdo, 'bets') ? safeQuery($pdo, "SELECT SUM(win_amount) as total FROM bets WHERE result = 'win'") : 0;

// Recent transactions
$recent_transactions = [];
if (tableExists($pdo, 'transactions')) {
    try {
        $stmt = $pdo->query("
            SELECT t.*, u.username 
            FROM transactions t 
            JOIN users u ON t.user_id = u.id 
            ORDER BY t.created_at DESC 
            LIMIT 10
        ");
        $recent_transactions = $stmt->fetchAll();
    } catch (Exception $e) {
        $recent_transactions = [];
    }
}

// Recent bets
$recent_bets = [];
if (tableExists($pdo, 'bets') && tableExists($pdo, 'games')) {
    try {
        $stmt = $pdo->query("
            SELECT b.*, u.username, g.name as game_name 
            FROM bets b 
            JOIN users u ON b.user_id = u.id 
            JOIN games g ON b.game_id = g.id 
            ORDER BY b.created_at DESC 
            LIMIT 10
        ");
        $recent_bets = $stmt->fetchAll();
    } catch (Exception $e) {
        $recent_bets = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Crypto Casino</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #ffd700;
        }
        
        .stat-card h3 {
            color: #343a40;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        
        .stat-card p {
            color: #6c757d;
            margin: 0;
            font-weight: 500;
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: #ffd700;
            float: right;
            margin-top: -0.5rem;
        }
        
        .content-section {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .content-section h4 {
            color: #343a40;
            margin-bottom: 1rem;
            border-bottom: 2px solid #ffd700;
            padding-bottom: 0.5rem;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
        }
        
        .badge-success {
            background: #28a745;
        }
        
        .badge-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .badge-danger {
            background: #dc3545;
        }
        
        .badge-info {
            background: #17a2b8;
        }
        
        .admin-header {
            background: #fff;
            padding: 1rem 2rem;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .admin-header h1 {
            color: #343a40;
            margin: 0;
        }
        
        .admin-header p {
            color: #6c757d;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <i class="fas fa-shield-alt admin-icon"></i>
            <h4>Admin Panel</h4>
        </div>
        
        <div class="sidebar-nav">
            <!-- Dashboard -->
            <div class="nav-section">
                <a href="index.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
            <!-- Management -->
            <div class="nav-section">
                <div class="nav-section-title">Management</div>
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                    <span class="nav-badge"><?php echo number_format($stats['total_users']); ?></span>
                </a>
                <a href="games.php" class="nav-link">
                    <i class="fas fa-gamepad"></i>
                    <span>Games</span>
                </a>
                <a href="kyc.php" class="nav-link">
                    <i class="fas fa-id-card"></i>
                    <span>KYC Verification</span>
                </a>
            </div>
            
            <!-- Financial -->
            <div class="nav-section">
                <div class="nav-section-title">Financial</div>
                <a href="transactions.php" class="nav-link">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Transactions</span>
                </a>
                <a href="deposits.php" class="nav-link">
                    <i class="fas fa-arrow-down"></i>
                    <span>Deposits</span>
                </a>
                <a href="withdrawals.php" class="nav-link">
                    <i class="fas fa-arrow-up"></i>
                    <span>Withdrawals</span>
                </a>
            </div>
            
            <!-- Analytics -->
            <div class="nav-section">
                <div class="nav-section-title">Analytics</div>
                <a href="reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </div>
            
            <!-- Support -->
            <div class="nav-section">
                <div class="nav-section-title">Support</div>
                <a href="chat.php" class="nav-link">
                    <i class="fas fa-comments"></i>
                    <span>Live Chat</span>
                </a>
            </div>
            
            <!-- System -->
            <div class="nav-section">
                <div class="nav-section-title">System</div>
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>
        
        <!-- Logout Section -->
        <div class="logout-section">
            <a href="../logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Admin Content -->
    <div class="admin-content">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </h1>
            <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_users']); ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['active_users_today']); ?></div>
                <div class="stat-label">Active Today</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_deposits'], 8); ?></div>
                <div class="stat-label">Total Deposits (BTC)</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_withdrawals'], 8); ?></div>
                <div class="stat-label">Total Withdrawals (BTC)</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_wagered'], 8); ?></div>
                <div class="stat-label">Total Wagered (BTC)</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_won'], 8); ?></div>
                <div class="stat-label">Total Won (BTC)</div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-lg-6">
                <div class="content-section">
                    <h4><i class="fas fa-exchange-alt me-2"></i>Recent Transactions</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_transactions as $tx): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tx['username']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo getTransactionBadgeClass($tx['type']); ?>">
                                            <?php echo ucfirst($tx['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($tx['amount'], 8); ?> BTC</td>
                                    <td>
                                        <span class="badge badge-<?php echo getStatusBadgeClass($tx['status']); ?>">
                                            <?php echo ucfirst($tx['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, H:i', strtotime($tx['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="content-section">
                    <h4><i class="fas fa-gamepad me-2"></i>Recent Bets</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Game</th>
                                    <th>Bet</th>
                                    <th>Result</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bets as $bet): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($bet['username']); ?></td>
                                    <td><?php echo htmlspecialchars($bet['game_name']); ?></td>
                                    <td><?php echo number_format($bet['bet_amount'], 8); ?> BTC</td>
                                    <td>
                                        <?php if ($bet['result'] === 'win'): ?>
                                            <span class="badge badge-success">
                                                Win (<?php echo number_format($bet['multiplier'], 2); ?>x)
                                            </span>
                                        <?php elseif ($bet['result'] === 'loss'): ?>
                                            <span class="badge badge-danger">Loss</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, H:i', strtotime($bet['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-section">
            <h4><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
            <div class="row">
                <div class="col-md-3">
                    <a href="users.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-users me-2"></i>Manage Users
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="withdrawals.php" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-arrow-up me-2"></i>Process Withdrawals
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="kyc.php" class="btn btn-info w-100 mb-2">
                        <i class="fas fa-id-card me-2"></i>KYC Requests
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="settings.php" class="btn btn-secondary w-100 mb-2">
                        <i class="fas fa-cog me-2"></i>Site Settings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('show');
        }
        
        // Auto-refresh dashboard every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>

<?php
function getTransactionBadgeClass($type) {
    switch ($type) {
        case 'deposit': return 'success';
        case 'withdrawal': return 'warning';
        case 'bet': return 'info';
        case 'win': return 'success';
        case 'bonus': return 'info';
        default: return 'secondary';
    }
}

function getStatusBadgeClass($status) {
    switch ($status) {
        case 'completed': return 'success';
        case 'pending': return 'warning';
        case 'failed': return 'danger';
        case 'cancelled': return 'secondary';
        default: return 'info';
    }
}
?> 