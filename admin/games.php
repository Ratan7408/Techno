<?php
/**
 * Games Management Page
 * Casino Website Admin Panel
 */

session_start();
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

// Check if admin is logged in
if (!$auth->isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$admin_role = $_SESSION['admin_role'];
$pdo = getDBConnection();

$success = '';
$error = '';

// Handle game actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $game_id = $_POST['game_id'] ?? '';
    
    if ($action && $game_id) {
        switch ($action) {
            case 'enable':
                $stmt = $pdo->prepare("UPDATE games SET status = 'active' WHERE id = ?");
                if ($stmt->execute([$game_id])) {
                    $success = 'Game enabled successfully';
                }
                break;
            case 'disable':
                $stmt = $pdo->prepare("UPDATE games SET status = 'inactive' WHERE id = ?");
                if ($stmt->execute([$game_id])) {
                    $success = 'Game disabled successfully';
                }
                break;
            case 'maintenance':
                $stmt = $pdo->prepare("UPDATE games SET status = 'maintenance' WHERE id = ?");
                if ($stmt->execute([$game_id])) {
                    $success = 'Game put in maintenance mode';
                }
                break;
            case 'update_settings':
                $min_bet = $_POST['min_bet'] ?? 0.00000001;
                $max_bet = $_POST['max_bet'] ?? 1000;
                $house_edge = $_POST['house_edge'] ?? 0.01;
                
                $stmt = $pdo->prepare("UPDATE games SET min_bet = ?, max_bet = ?, house_edge = ? WHERE id = ?");
                if ($stmt->execute([$min_bet, $max_bet, $house_edge, $game_id])) {
                    $success = 'Game settings updated successfully';
                }
                break;
        }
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

// Get games with statistics
$games = [];
if (tableExists($pdo, 'games')) {
    if (tableExists($pdo, 'bets')) {
        $sql = "
            SELECT g.*, 
                   COUNT(b.id) as total_bets,
                   SUM(b.bet_amount) as total_wagered,
                   SUM(CASE WHEN b.result = 'win' THEN b.win_amount ELSE 0 END) as total_won,
                   AVG(b.bet_amount) as avg_bet
            FROM games g
            LEFT JOIN bets b ON g.id = b.game_id
            GROUP BY g.id
            ORDER BY g.created_at DESC
        ";
    } else {
        $sql = "SELECT g.*, 0 as total_bets, 0 as total_wagered, 0 as total_won, 0 as avg_bet FROM games g ORDER BY g.created_at DESC";
    }
    $games = $pdo->query($sql)->fetchAll();
}

// Get overall statistics
$stats = [];
$stats['total_games'] = $pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();
$stats['active_games'] = $pdo->query("SELECT COUNT(*) FROM games WHERE status = 'active'")->fetchColumn();
$stats['total_bets'] = $pdo->query("SELECT COUNT(*) FROM bets")->fetchColumn();
$stats['total_wagered'] = $pdo->query("SELECT SUM(bet_amount) FROM bets")->fetchColumn() ?? 0;
$stats['total_won'] = $pdo->query("SELECT SUM(win_amount) FROM bets WHERE result = 'win'")->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games Management - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-sidebar {
            background: #343a40;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }
        
        .admin-content {
            margin-left: 250px;
            padding: 2rem;
        }
        
        .sidebar-header {
            background: #212529;
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #495057;
        }
        
        .sidebar-header h4 {
            color: #ffd700;
            margin: 0;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .nav-link {
            color: #adb5bd;
            padding: 0.75rem 1.5rem;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .nav-link:hover {
            color: #fff;
            background: rgba(255, 215, 0, 0.1);
        }
        
        .nav-link.active {
            color: #ffd700;
            background: rgba(255, 215, 0, 0.2);
            border-left: 3px solid #ffd700;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 0.5rem;
        }
        
        .page-header {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            color: #333;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }
        
        .game-card {
            background: #fff;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .game-card:hover {
            transform: translateY(-5px);
        }
        
        .game-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .game-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #000;
            margin-right: 1rem;
        }
        
        .game-info h5 {
            margin: 0;
            color: #333;
            font-weight: bold;
        }
        
        .game-info p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-maintenance {
            background: #fff3cd;
            color: #856404;
        }
        
        .game-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .game-stat {
            text-align: center;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .game-stat-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }
        
        .game-stat-label {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .game-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #000;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-shield-alt me-2"></i>Admin Panel</h4>
        </div>
        <div class="sidebar-nav">
            <a href="index.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
            <a href="users.php" class="nav-link">
                <i class="fas fa-users"></i>Users
            </a>
            <a href="games.php" class="nav-link active">
                <i class="fas fa-gamepad"></i>Games
            </a>
            <a href="transactions.php" class="nav-link">
                <i class="fas fa-exchange-alt"></i>Transactions
            </a>
            <a href="deposits.php" class="nav-link">
                <i class="fas fa-arrow-down"></i>Deposits
            </a>
            <a href="withdrawals.php" class="nav-link">
                <i class="fas fa-arrow-up"></i>Withdrawals
            </a>
            <a href="kyc.php" class="nav-link">
                <i class="fas fa-id-card"></i>KYC Verification
            </a>
            <a href="settings.php" class="nav-link">
                <i class="fas fa-cog"></i>Settings
            </a>
            <a href="reports.php" class="nav-link">
                <i class="fas fa-chart-bar"></i>Reports
            </a>
            <a href="chat.php" class="nav-link">
                <i class="fas fa-comments"></i>Live Chat
            </a>
            <hr class="text-muted">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-gamepad me-2"></i>Games Management
            </h1>
            <p class="text-muted">Manage casino games, control settings, and monitor performance</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon text-primary">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="stat-value"><?php echo $stats['total_games']; ?></div>
                <div class="stat-label">Total Games</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-play"></i>
                </div>
                <div class="stat-value"><?php echo $stats['active_games']; ?></div>
                <div class="stat-label">Active Games</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-info">
                    <i class="fas fa-dice"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_bets']); ?></div>
                <div class="stat-label">Total Bets</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_wagered'], 8); ?></div>
                <div class="stat-label">Total Wagered (BTC)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_won'], 8); ?></div>
                <div class="stat-label">Total Won (BTC)</div>
            </div>
        </div>

        <!-- Games Grid -->
        <div class="games-grid">
            <?php foreach ($games as $game): ?>
                <div class="game-card">
                    <div class="game-header">
                        <div class="game-icon">
                            <?php
                            $icons = [
                                'crash' => 'fas fa-rocket',
                                'dice' => 'fas fa-dice',
                                'roulette' => 'fas fa-circle',
                                'slots' => 'fas fa-slot-machine',
                                'blackjack' => 'fas fa-spades',
                                'poker' => 'fas fa-heart',
                                'plinko' => 'fas fa-circle-notch',
                                'mines' => 'fas fa-bomb',
                                'tower' => 'fas fa-building'
                            ];
                            $icon = $icons[$game['type']] ?? 'fas fa-gamepad';
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                        </div>
                        <div class="game-info">
                            <h5><?php echo htmlspecialchars($game['name']); ?></h5>
                            <p><?php echo htmlspecialchars($game['description']); ?></p>
                        </div>
                        <span class="status-badge status-<?php echo $game['status']; ?> ms-auto">
                            <?php echo ucfirst($game['status']); ?>
                        </span>
                    </div>

                    <div class="game-stats">
                        <div class="game-stat">
                            <div class="game-stat-value"><?php echo number_format($game['total_bets']); ?></div>
                            <div class="game-stat-label">Total Bets</div>
                        </div>
                        <div class="game-stat">
                            <div class="game-stat-value"><?php echo number_format($game['total_wagered'], 8); ?></div>
                            <div class="game-stat-label">Wagered (BTC)</div>
                        </div>
                        <div class="game-stat">
                            <div class="game-stat-value"><?php echo number_format($game['total_won'], 8); ?></div>
                            <div class="game-stat-label">Won (BTC)</div>
                        </div>
                        <div class="game-stat">
                            <div class="game-stat-value"><?php echo number_format($game['avg_bet'] ?? 0, 8); ?></div>
                            <div class="game-stat-label">Avg Bet (BTC)</div>
                        </div>
                    </div>

                    <div class="game-actions">
                        <?php if ($game['status'] === 'active'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="disable">
                                <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-pause me-1"></i>Disable
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="enable">
                                <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-play me-1"></i>Enable
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="maintenance">
                            <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-tools me-1"></i>Maintenance
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#settingsModal<?php echo $game['id']; ?>">
                            <i class="fas fa-cog me-1"></i>Settings
                        </button>
                    </div>
                </div>

                <!-- Settings Modal -->
                <div class="modal fade" id="settingsModal<?php echo $game['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-cog me-2"></i><?php echo htmlspecialchars($game['name']); ?> Settings
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="update_settings">
                                    <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Minimum Bet (BTC)</label>
                                        <input type="number" class="form-control" name="min_bet" value="<?php echo $game['min_bet']; ?>" step="0.00000001" min="0">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Maximum Bet (BTC)</label>
                                        <input type="number" class="form-control" name="max_bet" value="<?php echo $game['max_bet']; ?>" step="0.00000001" min="0">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">House Edge (%)</label>
                                        <input type="number" class="form-control" name="house_edge" value="<?php echo $game['house_edge'] * 100; ?>" step="0.01" min="0" max="100">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html> 