<?php
/**
 * Game Control Panel
 * Admin control over game outputs and results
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

// Handle game control actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'set_crash_target':
            $target = floatval($_POST['crash_target']);
            $stmt = $pdo->prepare("UPDATE game_settings SET value = ? WHERE setting_key = 'crash_target'");
            if ($stmt->execute([$target])) {
                $success = "Crash target set to {$target}x";
            }
            break;
            
        case 'set_dice_result':
            $result = intval($_POST['dice_result']);
            $stmt = $pdo->prepare("UPDATE game_settings SET value = ? WHERE setting_key = 'dice_result'");
            if ($stmt->execute([$result])) {
                $success = "Dice result set to {$result}";
            }
            break;
            
        case 'set_win_rate':
            $game = $_POST['game'];
            $win_rate = floatval($_POST['win_rate']);
            $stmt = $pdo->prepare("UPDATE game_settings SET value = ? WHERE setting_key = ?");
            if ($stmt->execute([$win_rate, "{$game}_win_rate"])) {
                $success = "Win rate for {$game} set to {$win_rate}%";
            }
            break;
            
        case 'force_result':
            $game = $_POST['game'];
            $result = $_POST['result'];
            $stmt = $pdo->prepare("UPDATE game_settings SET value = ? WHERE setting_key = ?");
            if ($stmt->execute([$result, "{$game}_force_result"])) {
                $success = "Forced result for {$game} set to {$result}";
            }
            break;
            
        case 'clear_force':
            $game = $_POST['game'];
            $stmt = $pdo->prepare("UPDATE game_settings SET value = 'random' WHERE setting_key = ?");
            if ($stmt->execute(["{$game}_force_result"])) {
                $success = "Force result cleared for {$game}";
            }
            break;
    }
}

// Get current game settings
$settings = [];
$stmt = $pdo->query("SELECT setting_key, value FROM game_settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['value'];
}

// Get active games
$games = $pdo->query("SELECT * FROM games WHERE status = 'active'")->fetchAll();

// Get recent bets for monitoring
$recent_bets = $pdo->query("
    SELECT b.*, u.username, g.name as game_name 
    FROM bets b 
    JOIN users u ON b.user_id = u.id 
    JOIN games g ON b.game_id = g.id 
    WHERE b.created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ORDER BY b.created_at DESC 
    LIMIT 20
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Control - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <style>
        .control-panel {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .control-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .control-header {
            color: #ffd700;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
            padding-bottom: 1rem;
        }
        
        .control-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .control-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            color: #fff;
            outline: none;
        }
        
        .btn-control {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .btn-control:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: #fff;
        }
        
        .live-monitor {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
        
        .status-active {
            background: #28a745;
            animation: pulse 2s infinite;
        }
        
        .status-inactive {
            background: #dc3545;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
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
            <a href="games.php" class="nav-link">
                <i class="fas fa-gamepad"></i>Games
            </a>
            <a href="game-control.php" class="nav-link active">
                <i class="fas fa-sliders-h"></i>Game Control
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
        </div>
        
        <!-- Logout Section -->
        <div class="logout-section">
            <a href="logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-sliders-h me-2"></i>Game Control Panel
            </h1>
            <p class="text-muted">Control game outputs and results in real-time</p>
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

        <div class="control-panel">
            <div class="container-fluid">
                <div class="row">
                    <!-- Crash Game Control -->
                    <div class="col-lg-6">
                        <div class="control-card">
                            <div class="control-header">
                                <i class="fas fa-rocket me-2"></i>Crash Game Control
                            </div>
                            
                            <div class="live-monitor">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>
                                        <span class="status-indicator status-active"></span>
                                        Live Game Status
                                    </span>
                                    <span class="text-warning">
                                        Current Target: <?php echo $settings['crash_target'] ?? 'Random'; ?>x
                                    </span>
                                </div>
                            </div>
                            
                            <form method="POST">
                                <input type="hidden" name="action" value="set_crash_target">
                                
                                <label class="form-label text-light">Set Crash Target (multiplier)</label>
                                <input type="number" 
                                       name="crash_target" 
                                       class="control-input" 
                                       step="0.01" 
                                       min="1.01" 
                                       max="1000"
                                       placeholder="e.g., 2.5"
                                       value="<?php echo $settings['crash_target'] ?? ''; ?>">
                                
                                <div class="d-flex flex-wrap">
                                    <button type="submit" class="btn btn-control">
                                        <i class="fas fa-save me-1"></i>Set Target
                                    </button>
                                    
                                    <button type="button" class="btn btn-control btn-danger" onclick="setRandomCrash()">
                                        <i class="fas fa-random me-1"></i>Random
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Dice Game Control -->
                    <div class="col-lg-6">
                        <div class="control-card">
                            <div class="control-header">
                                <i class="fas fa-dice me-2"></i>Dice Game Control
                            </div>
                            
                            <div class="live-monitor">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>
                                        <span class="status-indicator status-active"></span>
                                        Live Game Status
                                    </span>
                                    <span class="text-warning">
                                        Next Result: <?php echo $settings['dice_result'] ?? 'Random'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <form method="POST">
                                <input type="hidden" name="action" value="set_dice_result">
                                
                                <label class="form-label text-light">Set Dice Result (1-100)</label>
                                <input type="number" 
                                       name="dice_result" 
                                       class="control-input" 
                                       min="1" 
                                       max="100"
                                       placeholder="e.g., 75"
                                       value="<?php echo $settings['dice_result'] ?? ''; ?>">
                                
                                <div class="d-flex flex-wrap">
                                    <button type="submit" class="btn btn-control">
                                        <i class="fas fa-save me-1"></i>Set Result
                                    </button>
                                    
                                    <button type="button" class="btn btn-control btn-danger" onclick="setRandomDice()">
                                        <i class="fas fa-random me-1"></i>Random
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Win Rate Control -->
                    <div class="col-lg-6">
                        <div class="control-card">
                            <div class="control-header">
                                <i class="fas fa-percentage me-2"></i>Win Rate Control
                            </div>
                            
                            <?php foreach ($games as $game): ?>
                                <form method="POST" class="mb-3">
                                    <input type="hidden" name="action" value="set_win_rate">
                                    <input type="hidden" name="game" value="<?php echo $game['slug']; ?>">
                                    
                                    <label class="form-label text-light">
                                        <?php echo htmlspecialchars($game['name']); ?> Win Rate (%)
                                    </label>
                                    <input type="number" 
                                           name="win_rate" 
                                           class="control-input" 
                                           step="0.1" 
                                           min="0" 
                                           max="100"
                                           placeholder="e.g., 45.5"
                                           value="<?php echo $settings["{$game['slug']}_win_rate"] ?? '50'; ?>">
                                    
                                    <button type="submit" class="btn btn-control">
                                        <i class="fas fa-save me-1"></i>Set Win Rate
                                    </button>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Force Results -->
                    <div class="col-lg-6">
                        <div class="control-card">
                            <div class="control-header">
                                <i class="fas fa-magic me-2"></i>Force Results
                            </div>
                            
                            <?php foreach ($games as $game): ?>
                                <form method="POST" class="mb-3">
                                    <input type="hidden" name="game" value="<?php echo $game['slug']; ?>">
                                    
                                    <label class="form-label text-light">
                                        <?php echo htmlspecialchars($game['name']); ?> Force Result
                                    </label>
                                    
                                    <?php if ($game['type'] === 'crash'): ?>
                                        <select name="result" class="control-input">
                                            <option value="random" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'random' ? 'selected' : ''; ?>>Random</option>
                                            <option value="win" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'win' ? 'selected' : ''; ?>>Force Win</option>
                                            <option value="lose" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'lose' ? 'selected' : ''; ?>>Force Lose</option>
                                        </select>
                                    <?php elseif ($game['type'] === 'dice'): ?>
                                        <select name="result" class="control-input">
                                            <option value="random" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'random' ? 'selected' : ''; ?>>Random</option>
                                            <option value="win" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'win' ? 'selected' : ''; ?>>Force Win</option>
                                            <option value="lose" <?php echo ($settings["{$game['slug']}_force_result"] ?? '') === 'lose' ? 'selected' : ''; ?>>Force Lose</option>
                                        </select>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex flex-wrap">
                                        <button type="submit" name="action" value="force_result" class="btn btn-control">
                                            <i class="fas fa-magic me-1"></i>Force Result
                                        </button>
                                        
                                        <button type="submit" name="action" value="clear_force" class="btn btn-control btn-danger">
                                            <i class="fas fa-times me-1"></i>Clear
                                        </button>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Live Bet Monitor -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="control-card">
                            <div class="control-header">
                                <i class="fas fa-eye me-2"></i>Live Bet Monitor
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-dark table-hover">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Game</th>
                                            <th>Bet Amount</th>
                                            <th>Status</th>
                                            <th>Time</th>
                                            <th>Actions</th>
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
                                                        <span class="badge bg-success">Win</span>
                                                    <?php elseif ($bet['result'] === 'loss'): ?>
                                                        <span class="badge bg-danger">Loss</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('H:i:s', strtotime($bet['created_at'])); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-info" onclick="viewBetDetails(<?php echo $bet['id']; ?>)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function setRandomCrash() {
            document.querySelector('input[name="crash_target"]').value = '';
            document.querySelector('form[action="set_crash_target"]').submit();
        }
        
        function setRandomDice() {
            document.querySelector('input[name="dice_result"]').value = '';
            document.querySelector('form[action="set_dice_result"]').submit();
        }
        
        function viewBetDetails(betId) {
            // Implement bet details modal
            alert('Bet details for ID: ' + betId);
        }
        
        // Auto-refresh every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
