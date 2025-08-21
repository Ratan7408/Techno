<?php
/**
 * Wallet Page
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

// Get recent transactions
$stmt = $pdo->prepare("
    SELECT * FROM transactions 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->execute([$user['id']]);
$transactions = $stmt->fetchAll();

$success = '';
$error = '';

// Handle deposit form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'deposit') {
        $amount = floatval($_POST['amount']);
        $crypto_type = $_POST['crypto_type'];
        
        if ($amount < 0.0001) {
            $error = 'Minimum deposit is 0.0001 BTC';
        } else {
            // Generate deposit address (in real implementation, this would connect to crypto API)
            $deposit_address = 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh';
            
            // Create transaction record
            $stmt = $pdo->prepare("
                INSERT INTO transactions (user_id, type, amount, crypto_type, status, deposit_address) 
                VALUES (?, 'deposit', ?, ?, 'pending', ?)
            ");
            $stmt->execute([$user['id'], $amount, $crypto_type, $deposit_address]);
            
            $success = 'Deposit request created. Please send ' . $amount . ' ' . strtoupper($crypto_type) . ' to the address below.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Crypto Casino</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .wallet-container {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .wallet-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .wallet-title {
            color: #ffd700;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .balance-display {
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
        
        .wallet-tabs {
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
        
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
            color: #fff;
        }
        
        .form-control::placeholder {
            color: #aaa;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            color: #000;
        }
        
        .crypto-option {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .crypto-option:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: #ffd700;
        }
        
        .crypto-option.selected {
            background: rgba(255, 215, 0, 0.2);
            border-color: #ffd700;
        }
        
        .crypto-icon {
            font-size: 2rem;
            margin-right: 1rem;
        }
        
        .deposit-address {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 10px;
            padding: 1rem;
            font-family: monospace;
            font-size: 0.9rem;
            color: #ffd700;
            word-break: break-all;
            margin-top: 1rem;
        }
        
        .transaction-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .transaction-info {
            color: #fff;
        }
        
        .transaction-amount {
            font-weight: bold;
            color: #ffd700;
        }
        
        .transaction-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }
        
        .status-completed {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }
        
        .status-failed {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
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
                <a class="nav-link active" href="wallet.php">Wallet</a>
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

    <div class="wallet-container">
        <div class="container">
            <div class="wallet-header">
                <h1 class="wallet-title">My Wallet</h1>
                <p class="text-light">Manage your deposits and withdrawals</p>
            </div>
            
            <div class="balance-display">
                <div class="balance-amount"><?php echo number_format($user_data['balance'], 8); ?> BTC</div>
                <div class="balance-label">Available Balance</div>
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
            
            <div class="wallet-tabs">
                <ul class="nav nav-tabs" id="walletTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="deposit-tab" data-bs-toggle="tab" data-bs-target="#deposit" type="button" role="tab">
                            <i class="fas fa-arrow-down me-2"></i>
                            Deposit
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="withdraw-tab" data-bs-toggle="tab" data-bs-target="#withdraw" type="button" role="tab">
                            <i class="fas fa-arrow-up me-2"></i>
                            Withdraw
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                            <i class="fas fa-history me-2"></i>
                            History
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="walletTabsContent">
                    <!-- Deposit Tab -->
                    <div class="tab-pane fade show active" id="deposit" role="tabpanel">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="deposit">
                            
                            <div class="mb-3">
                                <label class="form-label text-light">Select Cryptocurrency</label>
                                <div class="crypto-options">
                                    <div class="crypto-option selected" data-crypto="btc">
                                        <i class="fab fa-bitcoin crypto-icon text-warning"></i>
                                        <span class="text-light">Bitcoin (BTC)</span>
                                    </div>
                                    <div class="crypto-option" data-crypto="eth">
                                        <i class="fab fa-ethereum crypto-icon text-info"></i>
                                        <span class="text-light">Ethereum (ETH)</span>
                                    </div>
                                    <div class="crypto-option" data-crypto="usdt">
                                        <i class="fas fa-dollar-sign crypto-icon text-success"></i>
                                        <span class="text-light">USDT (Tether)</span>
                                    </div>
                                </div>
                                <input type="hidden" name="crypto_type" id="crypto_type" value="btc">
                            </div>
                            
                            <div class="mb-3">
                                <label for="amount" class="form-label text-light">Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" step="0.00000001" min="0.0001" placeholder="Enter amount" required>
                                <div class="form-text text-light">Minimum deposit: 0.0001 BTC</div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-down me-2"></i>
                                Create Deposit
                            </button>
                        </form>
                        
                        <?php if ($success): ?>
                            <div class="deposit-address">
                                <strong>Deposit Address:</strong><br>
                                bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Withdraw Tab -->
                    <div class="tab-pane fade" id="withdraw" role="tabpanel">
                        <div class="text-center">
                            <i class="fas fa-tools" style="font-size: 4rem; color: #ffd700; margin-bottom: 1rem;"></i>
                            <h4 class="text-light">Withdrawal System</h4>
                            <p class="text-light">Coming soon! Our withdrawal system is under development.</p>
                            <p class="text-light">For now, please contact support for withdrawals.</p>
                        </div>
                    </div>
                    
                    <!-- History Tab -->
                    <div class="tab-pane fade" id="history" role="tabpanel">
                        <h4 class="text-light mb-3">Transaction History</h4>
                        
                        <?php if (empty($transactions)): ?>
                            <p class="text-light">No transactions yet.</p>
                        <?php else: ?>
                            <?php foreach ($transactions as $transaction): ?>
                                <div class="transaction-item">
                                    <div class="transaction-info">
                                        <div class="text-light">
                                            <strong><?php echo ucfirst($transaction['type']); ?></strong>
                                            <?php if ($transaction['crypto_type']): ?>
                                                (<?php echo strtoupper($transaction['crypto_type']); ?>)
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.9rem;">
                                            <?php echo date('M j, Y H:i', strtotime($transaction['created_at'])); ?>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="transaction-amount me-3">
                                            <?php echo number_format($transaction['amount'], 8); ?> BTC
                                        </div>
                                        <span class="transaction-status status-<?php echo $transaction['status']; ?>">
                                            <?php echo ucfirst($transaction['status']); ?>
                                        </span>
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
    <script>
        // Crypto selection
        document.querySelectorAll('.crypto-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.crypto-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('crypto_type').value = this.dataset.crypto;
            });
        });
    </script>
</body>
</html> 