<?php
/**
 * Crash Game
 * Real-time multiplier game with provably fair system
 */

session_start();
// Use absolute path to ensure it works from any directory
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

// Check if user is logged in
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
    <title>Crash Game - Crypto Casino</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/games.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .crash-game {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .game-header {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .game-header h1 {
            color: #ffd700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .crash-display {
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid #ffd700;
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .crash-multiplier {
            font-size: 4rem;
            font-weight: bold;
            color: #ffd700;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            margin-bottom: 1rem;
        }
        
        .crash-status {
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 1rem;
        }
        
        .crash-timer {
            font-size: 1.5rem;
            color: #ff6b6b;
            font-weight: bold;
        }
        
        .crash-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        .betting-panel {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .bet-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        
        .bet-input {
            flex: 1;
            min-width: 200px;
        }
        
        .bet-input input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            width: 100%;
        }
        
        .bet-input input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            color: #fff;
            outline: none;
        }
        
        .bet-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-bet {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: #fff;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-bet:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-cashout {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: none;
        }
        
        .btn-cashout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .btn-cashout.active {
            display: inline-block;
        }
        
        .auto-cashout {
            margin-top: 1rem;
        }
        
        .auto-cashout input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            width: 150px;
        }
        
        .game-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .info-card h4 {
            color: #ffd700;
            margin-bottom: 0.5rem;
        }
        
        .info-card p {
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            margin: 0;
        }
        
        .crash-history {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
        }
        
        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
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
        
        .chat-panel {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 1.5rem;
            height: 400px;
            display: flex;
            flex-direction: column;
        }
        
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 1rem;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }
        
        .chat-message {
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        
        .chat-message.user {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
        }
        
        .chat-message.system {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            text-align: center;
        }
        
        .chat-input {
            display: flex;
            gap: 0.5rem;
        }
        
        .chat-input input {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.5rem;
            border-radius: 5px;
        }
        
        .chat-input button {
            background: #ffd700;
            border: none;
            color: #000;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .bet-controls {
                flex-direction: column;
            }
            
            .bet-buttons {
                justify-content: center;
            }
            
            .crash-multiplier {
                font-size: 3rem;
            }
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

    <div class="crash-game">
        <div class="container">
            <!-- Game Header -->
            <div class="game-header">
                <h1><i class="fas fa-rocket me-2"></i>Crash Game</h1>
                <p class="text-light">Real-time multiplier game with instant payouts</p>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Crash Display -->
                    <div class="crash-display">
                        <canvas id="crashCanvas" class="crash-canvas"></canvas>
                        <div class="crash-multiplier" id="crashMultiplier">1.00x</div>
                        <div class="crash-status" id="crashStatus">Waiting for next round...</div>
                        <div class="crash-timer" id="crashTimer">30</div>
                    </div>

                    <!-- Betting Panel -->
                    <div class="betting-panel">
                        <h4 class="text-warning mb-3">Place Your Bet</h4>
                        
                        <div class="bet-controls">
                            <div class="bet-input">
                                <input type="number" 
                                       id="betAmount" 
                                       placeholder="Bet amount" 
                                       min="0.00000001" 
                                       step="0.00000001"
                                       value="0.001">
                            </div>
                            
                            <div class="bet-input">
                                <input type="number" 
                                       id="autoCashout" 
                                       placeholder="Auto cashout at" 
                                       min="1.01" 
                                       step="0.01"
                                       value="2.00">
                            </div>
                        </div>
                        
                        <div class="bet-buttons">
                            <button class="btn btn-bet" id="placeBetBtn">
                                <i class="fas fa-play me-2"></i>Place Bet
                            </button>
                            <button class="btn btn-cashout" id="cashoutBtn">
                                <i class="fas fa-hand-holding-usd me-2"></i>Cashout
                            </button>
                        </div>
                    </div>

                    <!-- Game Info -->
                    <div class="game-info">
                        <div class="info-card">
                            <h4>Your Bet</h4>
                            <p id="userBet">0.00000000 BTC</p>
                        </div>
                        <div class="info-card">
                            <h4>Potential Win</h4>
                            <p id="potentialWin">0.00000000 BTC</p>
                        </div>
                        <div class="info-card">
                            <h4>Players</h4>
                            <p id="playerCount">0</p>
                        </div>
                        <div class="info-card">
                            <h4>Total Bet</h4>
                            <p id="totalBet">0.00000000 BTC</p>
                        </div>
                    </div>

                    <!-- Crash History -->
                    <div class="crash-history">
                        <h4 class="text-warning mb-3">Recent Results</h4>
                        <div class="history-grid" id="crashHistory"></div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Chat Panel -->
                    <div class="chat-panel">
                        <h5 class="text-warning mb-3">Live Chat</h5>
                        <div class="chat-messages" id="chatMessages">
                            <div class="chat-message system">
                                Welcome to Crash Game! Good luck!
                            </div>
                        </div>
                        <div class="chat-input">
                            <input type="text" 
                                   id="chatInput" 
                                   placeholder="Type your message..."
                                   maxlength="200">
                            <button onclick="sendChatMessage()">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        class CrashGame {
            constructor() {
                this.canvas = document.getElementById('crashCanvas');
                this.ctx = this.canvas.getContext('2d');
                this.multiplier = 1.0;
                this.isRunning = false;
                this.isBetPlaced = false;
                this.betAmount = 0;
                this.autoCashout = 2.0;
                this.gameTimer = 30;
                this.animationId = null;
                this.serverSeed = '';
                this.clientSeed = '';
                this.nonce = 0;
                
                // New timing and pacing controls
                this.speedPerSecond = 0.35; // how many multiplier points per second to add (was +0.01 per frame)
                this.lastTimestamp = null;   // for delta time
                this.targetCrash = 0;        // target crash multiplier for current round
                
                this.init();
            }

            init() {
                this.setupCanvas();
                this.setupEventListeners();
                this.startGameLoop();
                this.loadHistory();
                this.updateDisplay();
            }

            setupCanvas() {
                this.canvas.width = this.canvas.offsetWidth;
                this.canvas.height = this.canvas.offsetHeight;
                
                window.addEventListener('resize', () => {
                    this.canvas.width = this.canvas.offsetWidth;
                    this.canvas.height = this.canvas.offsetHeight;
                });
            }

            setupEventListeners() {
                // Bet button
                document.getElementById('placeBetBtn').addEventListener('click', () => {
                    this.placeBet();
                });

                // Cashout button
                document.getElementById('cashoutBtn').addEventListener('click', () => {
                    this.cashout();
                });

                // Chat input
                document.getElementById('chatInput').addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        this.sendChatMessage();
                    }
                });

                // Auto cashout input
                document.getElementById('autoCashout').addEventListener('input', (e) => {
                    this.autoCashout = parseFloat(e.target.value) || 2.0;
                });

                // Bet amount input
                document.getElementById('betAmount').addEventListener('input', (e) => {
                    this.updatePotentialWin();
                });
            }

            placeBet() {
                const betAmount = parseFloat(document.getElementById('betAmount').value);
                const userBalance = <?php echo $user['balance']; ?>;
                
                if (betAmount <= 0) {
                    alert('Please enter a valid bet amount');
                    return;
                }
                
                if (betAmount > userBalance) {
                    alert('Insufficient balance');
                    return;
                }
                
                if (this.isBetPlaced) {
                    alert('Bet already placed');
                    return;
                }
                
                // Send bet to server
                fetch('../api/bet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        game: 'crash',
                        amount: betAmount,
                        auto_cashout: this.autoCashout
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.isBetPlaced = true;
                        this.betAmount = betAmount;
                        this.serverSeed = data.server_seed;
                        this.clientSeed = data.client_seed;
                        this.nonce = data.nonce;
                        
                        document.getElementById('placeBetBtn').disabled = true;
                        document.getElementById('cashoutBtn').classList.add('active');
                        
                        this.addChatMessage('system', `You placed a bet of ${betAmount} BTC`);
                        this.updateDisplay();
                    } else {
                        alert('Bet failed: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error placing bet:', error);
                    alert('Error placing bet');
                });
            }

            cashout() {
                if (!this.isBetPlaced || !this.isRunning) {
                    return;
                }
                
                const winAmount = this.betAmount * this.multiplier;
                
                fetch('../api/cashout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        game: 'crash',
                        multiplier: this.multiplier,
                        bet_id: this.betId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.addChatMessage('system', `Cashed out at ${this.multiplier.toFixed(2)}x! Won: ${winAmount.toFixed(8)} BTC`);
                        this.resetBet();
                        this.updateBalance(data.new_balance);
                    } else {
                        alert('Cashout failed: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error cashing out:', error);
                    alert('Error cashing out');
                });
            }

            startGameLoop() {
                const gameLoop = (timestamp) => {
                    if (this.lastTimestamp === null) this.lastTimestamp = timestamp;
                    const deltaSeconds = Math.min((timestamp - this.lastTimestamp) / 1000, 0.1); // clamp to avoid big jumps
                    this.lastTimestamp = timestamp;

                    if (this.isRunning) {
                        // Time-based multiplier growth
                        this.multiplier += this.speedPerSecond * deltaSeconds;
                        this.updateDisplay();
                        this.drawGraph();

                        // Auto cashout
                        if (this.isBetPlaced && this.multiplier >= this.autoCashout) {
                            this.cashout();
                        }

                        // Deterministic crash when reaching target
                        if (this.targetCrash && this.multiplier >= this.targetCrash) {
                            this.crash();
                        }
                    } else {
                        // Countdown between rounds
                        if (this.gameTimer > 0) {
                            // Decrease once per second using accumulated delta
                            this._countdownAccum = (this._countdownAccum || 0) + deltaSeconds;
                            if (this._countdownAccum >= 1) {
                                const ticks = Math.floor(this._countdownAccum);
                                this._countdownAccum -= ticks;
                                this.gameTimer = Math.max(0, this.gameTimer - ticks);
                                document.getElementById('crashTimer').textContent = this.gameTimer;
                            }
                        } else {
                            this.startNewGame();
                        }
                    }

                    this.animationId = requestAnimationFrame(gameLoop);
                };

                requestAnimationFrame(gameLoop);

                // Auto-start first game after 2 seconds
                setTimeout(() => {
                    this.startNewGame();
                }, 2000);
            }

            startNewGame() {
                this.isRunning = true;
                this.multiplier = 1.0;
                this.gameTimer = 30;
                this.lastTimestamp = null; // reset timing baseline
                this.targetCrash = this.generateCrashPoint();

                document.getElementById('crashStatus').textContent = 'GAME RUNNING';
                document.getElementById('crashStatus').style.color = '#28a745';
                document.getElementById('crashTimer').textContent = '';

                this.updateDisplay();
                this.drawGraph();

                this.addChatMessage('system', '🎮 New game started! Place your bets! (Crash target hidden)');
            }

            generateCrashPoint() {
                // Get admin-controlled crash target from server
                return fetch('../api/get-crash-target.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.target) {
                            return data.target;
                        } else {
                            // Fallback to client-side random if server fails
                            const r = Math.random();
                            if (r < 0.60) {
                                return 1.1 + Math.random() * 0.9;
                            } else if (r < 0.90) {
                                return 2.0 + Math.random() * 3.0;
                            } else if (r < 0.985) {
                                return 5.0 + Math.random() * 5.0;
                            }
                            return 10.0 + Math.random() * 40.0;
                        }
                    })
                    .catch(() => {
                        // Fallback to client-side random
                        const r = Math.random();
                        if (r < 0.60) {
                            return 1.1 + Math.random() * 0.9;
                        } else if (r < 0.90) {
                            return 2.0 + Math.random() * 3.0;
                        } else if (r < 0.985) {
                            return 5.0 + Math.random() * 5.0;
                        }
                        return 10.0 + Math.random() * 40.0;
                    });
            }

            updateDisplay() {
                document.getElementById('crashMultiplier').textContent = this.multiplier.toFixed(2) + 'x';
                document.getElementById('userBet').textContent = this.betAmount.toFixed(8) + ' BTC';
                this.updatePotentialWin();
                
                // Update multiplier color
                const multiplierElement = document.getElementById('crashMultiplier');
                if (this.multiplier >= 2) {
                    multiplierElement.style.color = '#28a745';
                } else if (this.multiplier >= 1.5) {
                    multiplierElement.style.color = '#ffc107';
                } else {
                    multiplierElement.style.color = '#ffd700';
                }
            }

            updatePotentialWin() {
                const betAmount = parseFloat(document.getElementById('betAmount').value) || 0;
                const potentialWin = betAmount * this.multiplier;
                document.getElementById('potentialWin').textContent = potentialWin.toFixed(8) + ' BTC';
            }

            drawGraph() {
                this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
                
                // Draw grid
                this.ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
                this.ctx.lineWidth = 1;
                
                for (let i = 0; i <= 10; i++) {
                    const x = (i / 10) * this.canvas.width;
                    this.ctx.beginPath();
                    this.ctx.moveTo(x, 0);
                    this.ctx.lineTo(x, this.canvas.height);
                    this.ctx.stroke();
                    
                    const y = (i / 10) * this.canvas.height;
                    this.ctx.beginPath();
                    this.ctx.moveTo(0, y);
                    this.ctx.lineTo(this.canvas.width, y);
                    this.ctx.stroke();
                }
                
                // Draw crash line
                this.ctx.strokeStyle = '#ffd700';
                this.ctx.lineWidth = 3;
                this.ctx.beginPath();
                this.ctx.moveTo(0, this.canvas.height);
                
                for (let x = 0; x <= this.canvas.width; x++) {
                    const time = (x / this.canvas.width) * 10;
                    const y = this.canvas.height - (Math.pow(1.1, time) * 30);
                    this.ctx.lineTo(x, y);
                }
                
                this.ctx.stroke();
            }

            crash() {
                this.isRunning = false;
                cancelAnimationFrame(this.animationId);
                this.lastTimestamp = null;
                
                document.getElementById('crashStatus').textContent = 'CRASHED at ' + this.multiplier.toFixed(2) + 'x';
                document.getElementById('crashStatus').style.color = '#ff6b6b';
                
                if (this.isBetPlaced) {
                    this.addChatMessage('system', `Game crashed at ${this.multiplier.toFixed(2)}x! You lost ${this.betAmount.toFixed(8)} BTC`);
                    this.resetBet();
                }
                
                this.addToHistory(this.multiplier, false);
                
                // Reset after 3 seconds
                setTimeout(() => {
                    this.resetGame();
                }, 3000);
            }

            resetGame() {
                this.multiplier = 1.0;
                this.isRunning = false;
                this.gameTimer = 10; // Shorter countdown for faster games
                this.lastTimestamp = null; // reset timing
                this.targetCrash = 0; // clear previous target
                
                document.getElementById('crashStatus').textContent = 'Next round in...';
                document.getElementById('crashStatus').style.color = '#ffc107';
                document.getElementById('crashMultiplier').textContent = '1.00x';
                document.getElementById('crashMultiplier').style.color = '#ffd700';
                document.getElementById('crashTimer').textContent = this.gameTimer;
                
                this.updateDisplay();
                this.drawGraph();
                
                // Add excitement
                this.addChatMessage('system', '⏰ Next round starting soon! Get ready!');
            }

            resetBet() {
                this.isBetPlaced = false;
                this.betAmount = 0;
                
                document.getElementById('placeBetBtn').disabled = false;
                document.getElementById('cashoutBtn').classList.remove('active');
                
                this.updateDisplay();
            }

            addChatMessage(type, message) {
                const chatMessages = document.getElementById('chatMessages');
                const messageDiv = document.createElement('div');
                messageDiv.className = `chat-message ${type}`;
                messageDiv.textContent = message;
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            sendChatMessage() {
                const input = document.getElementById('chatInput');
                const message = input.value.trim();
                
                if (message) {
                    this.addChatMessage('user', `<?php echo htmlspecialchars($user['username']); ?>: ${message}`);
                    input.value = '';
                }
            }

            loadHistory() {
                // Simulate history data
                const history = [1.5, 2.3, 1.1, 3.7, 1.8, 2.1, 1.3, 4.2, 1.6, 2.8];
                const historyGrid = document.getElementById('crashHistory');
                
                history.forEach(multiplier => {
                    const item = document.createElement('div');
                    item.className = `history-item ${multiplier >= 2 ? 'win' : 'lose'}`;
                    item.textContent = multiplier.toFixed(1) + 'x';
                    historyGrid.appendChild(item);
                });
            }

            addToHistory(multiplier, won) {
                const historyGrid = document.getElementById('crashHistory');
                const item = document.createElement('div');
                item.className = `history-item ${won ? 'win' : 'lose'}`;
                item.textContent = multiplier.toFixed(1) + 'x';
                
                historyGrid.insertBefore(item, historyGrid.firstChild);
                
                // Keep only last 20 items
                while (historyGrid.children.length > 20) {
                    historyGrid.removeChild(historyGrid.lastChild);
                }
            }

            updateBalance(newBalance) {
                // Update balance display (would be handled by main app)
                console.log('New balance:', newBalance);
            }
        }

        // Initialize game when page loads
        document.addEventListener('DOMContentLoaded', () => {
            window.crashGame = new CrashGame();
        });

        // Global function for chat
        function sendChatMessage() {
            if (window.crashGame) {
                window.crashGame.sendChatMessage();
            }
        }
    </script>
</body>
</html> 