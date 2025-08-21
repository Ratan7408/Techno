<?php
/**
 * User Dashboard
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

// Get user statistics
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$user_data = $stmt->fetch();

// Get recent bets
$stmt = $pdo->prepare("
    SELECT b.*, g.name as game_name 
    FROM bets b 
    JOIN games g ON b.game_id = g.id 
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC 
    LIMIT 10
");
$stmt->execute([$user['id']]);
$recent_bets = $stmt->fetchAll();

// Get recent transactions
$stmt = $pdo->prepare("
    SELECT * FROM transactions 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute([$user['id']]);
$recent_transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Crypto Casino</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .dashboard-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .welcome-text {
            color: #ffd700;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .balance-card {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            color: #000;
            font-weight: bold;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
        }
        
        .balance-amount {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
        
        .balance-label {
            font-size: 1.2rem;
            opacity: 0.8;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #ccc;
            font-size: 1rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .btn-action {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            color: #000;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            color: #ffd700;
        }
        
        .btn-secondary:hover {
            background: rgba(255, 215, 0, 0.1);
            color: #ffd700;
        }
        
        .recent-activity {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .activity-title {
            color: #ffd700;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            color: #fff;
        }
        
        .activity-amount {
            font-weight: bold;
            color: #ffd700;
        }
        
        .activity-time {
            color: #ccc;
            font-size: 0.9rem;
        }
        
        .game-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .game-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #fff;
        }
        
        .game-card:hover {
            transform: translateY(-5px);
            border-color: #ffd700;
            color: #fff;
        }
        
        .game-icon {
            font-size: 3rem;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .game-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .game-description {
            color: #ccc;
            font-size: 0.9rem;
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

    <div class="dashboard-container">
        <div class="container">
            <div class="dashboard-header">
                <h1 class="welcome-text">Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h1>
                <p class="text-light">Your gaming dashboard</p>
            </div>
            
            <div class="balance-card">
                <div class="balance-amount"><?php echo number_format($user_data['balance'], 8); ?> BTC</div>
                <div class="balance-label">Available Balance</div>
            </div>
            
            <div class="action-buttons">
                <a href="wallet.php" class="btn btn-action">
                    <i class="fas fa-wallet"></i>
                    Deposit
                </a>
                <a href="wallet.php" class="btn btn-action btn-secondary">
                    <i class="fas fa-money-bill-wave"></i>
                    Withdraw
                </a>
                <a href="games/crash.php" class="btn btn-action">
                    <i class="fas fa-rocket"></i>
                    Play Crash
                </a>
                <a href="games/dice.php" class="btn btn-action btn-secondary">
                    <i class="fas fa-dice"></i>
                    Play Dice
                </a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($user_data['total_deposited'], 8); ?></div>
                    <div class="stat-label">Total Deposited</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($user_data['total_won'], 8); ?></div>
                    <div class="stat-label">Total Won</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($user_data['total_wagered'], 8); ?></div>
                    <div class="stat-label">Total Wagered</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="stat-value">VIP <?php echo $user_data['vip_level']; ?></div>
                    <div class="stat-label">VIP Level</div>
                </div>
            </div>
            
            <div class="game-grid">
                <a href="games/crash.php" class="game-card">
                    <div class="game-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="game-name">Crash</div>
                    <div class="game-description">Real-time multiplier game</div>
                </a>
                
                <a href="games/dice.php" class="game-card">
                    <div class="game-icon">
                        <i class="fas fa-dice"></i>
                    </div>
                    <div class="game-name">Dice</div>
                    <div class="game-description">Classic dice rolling</div>
                </a>
                
                <a href="games/roulette.php" class="game-card">
                    <div class="game-icon">
                        <i class="fas fa-circle"></i>
                    </div>
                    <div class="game-name">Roulette</div>
                    <div class="game-description">European roulette</div>
                </a>
                
                <a href="games/slots.php" class="game-card">
                    <div class="game-icon">
                        <i class="fas fa-slot-machine"></i>
                    </div>
                    <div class="game-name">Slots</div>
                    <div class="game-description">Slot machines</div>
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="recent-activity">
                        <h3 class="activity-title">
                            <i class="fas fa-history"></i>
                            Recent Bets
                        </h3>
                        
                        <?php if (empty($recent_bets)): ?>
                            <p class="text-light">No bets yet. Start playing to see your history!</p>
                        <?php else: ?>
                            <?php foreach ($recent_bets as $bet): ?>
                                <div class="activity-item">
                                    <div class="activity-info">
                                        <div><?php echo htmlspecialchars($bet['game_name']); ?></div>
                                        <div class="activity-time"><?php echo date('M j, Y H:i', strtotime($bet['created_at'])); ?></div>
                                    </div>
                                    <div class="activity-amount">
                                        <?php if ($bet['result'] === 'win'): ?>
                                            +<?php echo number_format($bet['win_amount'], 8); ?> BTC
                                        <?php else: ?>
                                            -<?php echo number_format($bet['bet_amount'], 8); ?> BTC
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="recent-activity">
                        <h3 class="activity-title">
                            <i class="fas fa-exchange-alt"></i>
                            Recent Transactions
                        </h3>
                        
                        <?php if (empty($recent_transactions)): ?>
                            <p class="text-light">No transactions yet.</p>
                        <?php else: ?>
                            <?php foreach ($recent_transactions as $transaction): ?>
                                <div class="activity-item">
                                    <div class="activity-info">
                                        <div><?php echo ucfirst($transaction['type']); ?></div>
                                        <div class="activity-time"><?php echo date('M j, Y H:i', strtotime($transaction['created_at'])); ?></div>
                                    </div>
                                    <div class="activity-amount">
                                        <?php echo number_format($transaction['amount'], 8); ?> BTC
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html> 