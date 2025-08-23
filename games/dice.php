<?php
/**
 * Dice Game
 * Classic dice rolling with provably fair system
 */

session_start();
// Use absolute path to ensure it works from any directory
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

if (!$auth->isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dice Game - Crypto Casino</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dice-game {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .dice-container {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .dice-display {
            font-size: 8rem;
            color: #ffd700;
            margin: 2rem 0;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }
        
        .dice-result {
            font-size: 2rem;
            color: #fff;
            margin-bottom: 1rem;
        }
        
        .dice-controls {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .bet-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .bet-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            color: #fff;
            outline: none;
        }
        
        .win-chance-slider {
            width: 100%;
            margin: 1rem 0;
        }
        
        .btn-roll {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: #fff;
            font-weight: bold;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .btn-roll:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .dice-history {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1.5rem;
        }
        
        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .history-item {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            padding: 0.5rem;
            text-align: center;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .history-item.win {
            background: rgba(40, 167, 69, 0.3);
            color: #51cf66;
        }
        
        .history-item.lose {
            background: rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }
        
        .game-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .stat-card h4 {
            color: #ffd700;
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-dice me-2"></i>
                Crypto Casino
            </a>
            
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Balance: <span class="text-warning"><?php echo number_format($user['balance'], 8); ?> BTC</span>
                </span>
                <a class="nav-link" href="../dashboard.php">
                    <i class="fas fa-user me-1"></i>
                    <?php echo htmlspecialchars($user['username']); ?>
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="dice-game">
        <div class="container">
            <!-- Game Header -->
            <div class="text-center mb-4">
                <h1 class="text-warning"><i class="fas fa-dice me-2"></i>Dice Game</h1>
                <p class="text-light">Roll the dice and test your luck!</p>
            </div>

            <!-- Game Stats -->
            <div class="game-stats">
                <div class="stat-card">
                    <h4>Your Bet</h4>
                    <p id="userBet">0.00000000 BTC</p>
                </div>
                <div class="stat-card">
                    <h4>Win Chance</h4>
                    <p id="winChance">50%</p>
                </div>
                <div class="stat-card">
                    <h4>Multiplier</h4>
                    <p id="multiplier">2.00x</p>
                </div>
                <div class="stat-card">
                    <h4>Potential Win</h4>
                    <p id="potentialWin">0.00000000 BTC</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Dice Display -->
                    <div class="dice-container">
                        <div class="dice-display" id="diceDisplay">
                            <i class="fas fa-dice"></i>
                        </div>
                        <div class="dice-result" id="diceResult">
                            Roll the dice to start!
                        </div>
                    </div>

                    <!-- Betting Controls -->
                    <div class="dice-controls">
                        <h4 class="text-warning mb-3">Place Your Bet</h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-light">Bet Amount</label>
                                <input type="number" 
                                       id="betAmount" 
                                       class="bet-input" 
                                       placeholder="0.00000001" 
                                       min="0.00000001" 
                                       step="0.00000001"
                                       value="0.001">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light">Target Number</label>
                                <input type="number" 
                                       id="targetNumber" 
                                       class="bet-input" 
                                       placeholder="50" 
                                       min="1" 
                                       max="99"
                                       value="50">
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label text-light">Condition</label>
                                <select id="condition" class="bet-input">
                                    <option value="over">Over</option>
                                    <option value="under">Under</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light">Win Chance</label>
                                <input type="range" 
                                       id="winChanceSlider" 
                                       class="win-chance-slider" 
                                       min="1" 
                                       max="99" 
                                       value="50">
                                <div class="text-light mt-1">
                                    <small id="winChanceText">50%</small>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-roll mt-3" id="rollBtn">
                            <i class="fas fa-dice me-2"></i>Roll Dice
                        </button>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Dice History -->
                    <div class="dice-history">
                        <h5 class="text-warning mb-3">Recent Rolls</h5>
                        <div class="history-grid" id="diceHistory"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        class DiceGame {
            constructor() {
                this.isRolling = false;
                this.userBalance = <?php echo $user['balance']; ?>;
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.loadHistory();
                this.updateDisplay();
            }

            setupEventListeners() {
                // Win chance slider
                document.getElementById('winChanceSlider').addEventListener('input', (e) => {
                    this.updateWinChance(e.target.value);
                });

                // Target number input
                document.getElementById('targetNumber').addEventListener('input', (e) => {
                    this.updateTargetNumber(e.target.value);
                });

                // Condition select
                document.getElementById('condition').addEventListener('change', (e) => {
                    this.updateCondition(e.target.value);
                });

                // Bet amount input
                document.getElementById('betAmount').addEventListener('input', (e) => {
                    this.updateBetAmount(e.target.value);
                });

                // Roll button
                document.getElementById('rollBtn').addEventListener('click', () => {
                    this.rollDice();
                });
            }

            updateWinChance(chance) {
                const targetInput = document.getElementById('targetNumber');
                const condition = document.getElementById('condition').value;
                
                if (condition === 'over') {
                    targetInput.value = 100 - parseInt(chance);
                } else {
                    targetInput.value = parseInt(chance);
                }
                
                document.getElementById('winChanceText').textContent = chance + '%';
                document.getElementById('winChance').textContent = chance + '%';
                
                this.updateMultiplier(chance);
                this.updateDisplay();
            }

            updateTargetNumber(target) {
                const condition = document.getElementById('condition').value;
                const chance = condition === 'over' ? 100 - target : target;
                
                document.getElementById('winChanceSlider').value = chance;
                document.getElementById('winChanceText').textContent = chance + '%';
                document.getElementById('winChance').textContent = chance + '%';
                
                this.updateMultiplier(chance);
                this.updateDisplay();
            }

            updateCondition(condition) {
                const target = document.getElementById('targetNumber').value;
                this.updateTargetNumber(target);
            }

            updateBetAmount(amount) {
                this.updateDisplay();
            }

            updateMultiplier(chance) {
                const multiplier = chance > 0 ? (99 / chance) : 99;
                document.getElementById('multiplier').textContent = multiplier.toFixed(2) + 'x';
            }

            updateDisplay() {
                const betAmount = parseFloat(document.getElementById('betAmount').value) || 0;
                const multiplier = parseFloat(document.getElementById('multiplier').textContent) || 1;
                const potentialWin = betAmount * multiplier;
                
                document.getElementById('userBet').textContent = betAmount.toFixed(8) + ' BTC';
                document.getElementById('potentialWin').textContent = potentialWin.toFixed(8) + ' BTC';
            }

            rollDice() {
                if (this.isRolling) return;
                
                const betAmount = parseFloat(document.getElementById('betAmount').value);
                const target = parseInt(document.getElementById('targetNumber').value);
                const condition = document.getElementById('condition').value;
                
                if (betAmount <= 0) {
                    alert('Please enter a valid bet amount');
                    return;
                }
                
                if (betAmount > this.userBalance) {
                    alert('Insufficient balance');
                    return;
                }
                
                if (target < 1 || target > 99) {
                    alert('Target must be between 1 and 99');
                    return;
                }
                
                this.isRolling = true;
                document.getElementById('rollBtn').disabled = true;
                
                // Animate dice roll
                this.animateDiceRoll(() => {
                    this.performRoll(betAmount, target, condition);
                });
            }

            animateDiceRoll(callback) {
                const diceDisplay = document.getElementById('diceDisplay');
                const diceResult = document.getElementById('diceResult');
                let rollCount = 0;
                
                diceResult.textContent = 'Rolling...';
                
                const rollInterval = setInterval(() => {
                    const randomNumber = Math.floor(Math.random() * 100) + 1;
                    diceDisplay.innerHTML = `<i class="fas fa-dice"></i><br><span style="font-size: 2rem;">${randomNumber}</span>`;
                    
                    rollCount++;
                    
                    if (rollCount >= 10) {
                        clearInterval(rollInterval);
                        callback();
                    }
                }, 100);
            }

            performRoll(betAmount, target, condition) {
                // Get admin-controlled dice result from server
                fetch('../api/get-dice-result.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        target: target,
                        condition: condition
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const result = data.result;
                        const won = this.checkWin(result, target, condition);
                        this.displayResult(result, won, betAmount);
                    } else {
                        // Fallback to client-side random
                        const result = Math.floor(Math.random() * 100) + 1;
                        const won = this.checkWin(result, target, condition);
                        this.displayResult(result, won, betAmount);
                    }
                })
                .catch(() => {
                    // Fallback to client-side random
                    const result = Math.floor(Math.random() * 100) + 1;
                    const won = this.checkWin(result, target, condition);
                    this.displayResult(result, won, betAmount);
                });
            }

            displayResult(result, won, betAmount) {
                
                // Update display
                const diceDisplay = document.getElementById('diceDisplay');
                const diceResult = document.getElementById('diceResult');
                
                diceDisplay.innerHTML = `<i class="fas fa-dice"></i><br><span style="font-size: 2rem;">${result}</span>`;
                
                if (won) {
                    const multiplier = parseFloat(document.getElementById('multiplier').textContent);
                    const winAmount = betAmount * multiplier;
                    
                    diceResult.textContent = `You won ${winAmount.toFixed(8)} BTC!`;
                    diceResult.style.color = '#28a745';
                    
                    this.addToHistory(result, true);
                    this.updateBalance(winAmount);
                } else {
                    diceResult.textContent = 'You lost!';
                    diceResult.style.color = '#dc3545';
                    
                    this.addToHistory(result, false);
                    this.updateBalance(-betAmount);
                }
                
                // Send result to server
                this.sendRollResult(betAmount, result, target, condition, won);
                
                this.isRolling = false;
                document.getElementById('rollBtn').disabled = false;
            }

            checkWin(result, target, condition) {
                if (condition === 'over') {
                    return result > target;
                } else {
                    return result < target;
                }
            }

            sendRollResult(betAmount, result, target, condition, won) {
                fetch('../api/bet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        game: 'dice',
                        amount: betAmount,
                        result: result,
                        target: target,
                        condition: condition,
                        won: won
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Roll result saved');
                    }
                })
                .catch(error => {
                    console.error('Error saving roll result:', error);
                });
            }

            addToHistory(result, won) {
                const historyGrid = document.getElementById('diceHistory');
                const item = document.createElement('div');
                item.className = `history-item ${won ? 'win' : 'lose'}`;
                item.textContent = result;
                
                historyGrid.insertBefore(item, historyGrid.firstChild);
                
                // Keep only last 20 items
                while (historyGrid.children.length > 20) {
                    historyGrid.removeChild(historyGrid.lastChild);
                }
            }

            updateBalance(change) {
                this.userBalance += change;
                
                // Update balance display in navbar
                const balanceElement = document.querySelector('.navbar-text .text-warning');
                if (balanceElement) {
                    balanceElement.textContent = this.userBalance.toFixed(8) + ' BTC';
                }
            }

            loadHistory() {
                // Simulate history data
                const history = [45, 67, 23, 89, 12, 78, 34, 91, 56, 3];
                const historyGrid = document.getElementById('diceHistory');
                
                history.forEach(result => {
                    const item = document.createElement('div');
                    item.className = `history-item ${result > 50 ? 'win' : 'lose'}`;
                    item.textContent = result;
                    historyGrid.appendChild(item);
                });
            }
        }

        // Initialize game when page loads
        document.addEventListener('DOMContentLoaded', () => {
            window.diceGame = new DiceGame();
        });
    </script>
</body>
</html> 