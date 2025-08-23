<?php
/**
 * ActionMoney EGT Game Launcher
 * Casino Website
 */

session_start();
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$user = $auth->getCurrentUser();
$pdo = getDBConnection();

// Get user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$user_balance = $stmt->fetchColumn();

// Update session balance
$_SESSION['balance'] = $user_balance;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ActionMoney EGT - Crypto Casino</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #000;
            color: #fff;
            overflow: hidden;
        }
        
        .game-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            padding: 1rem;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .game-frame {
            position: fixed;
            top: 80px;
            left: 0;
            right: 0;
            bottom: 0;
            border: none;
            width: 100%;
            height: calc(100vh - 80px);
        }
        
        .back-button {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border: none;
            color: #000;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
            color: #000;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .balance-display {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: #ffd700;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Game Header -->
    <div class="game-header">
        <div class="d-flex align-items-center gap-3">
            <a href="../index.php" class="back-button">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Casino
            </a>
            <h4 class="mb-0">
                <i class="fas fa-slot-machine me-2"></i>
                ActionMoney EGT
            </h4>
        </div>
        
        <div class="user-info">
            <div class="balance-display">
                <i class="fas fa-coins me-2"></i>
                <?php echo number_format($user_balance, 8); ?> BTC
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user me-2"></i>
                    <?php echo htmlspecialchars($user['username']); ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="../dashboard.php">Dashboard</a></li>
                    <li><a class="dropdown-item" href="../wallet.php">Wallet</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Game Frame -->
    <iframe src="ActionMoneyEGT/index.html" class="game-frame" allowfullscreen></iframe>

    <!-- Bootstrap JS -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-refresh balance every 30 seconds
        setInterval(function() {
            fetch('../api/check-session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in && data.user) {
                        document.querySelector('.balance-display').innerHTML = 
                            '<i class="fas fa-coins me-2"></i>' + 
                            parseFloat(data.user.balance).toFixed(8) + ' BTC';
                    }
                });
        }, 30000);
    </script>
</body>
</html> 