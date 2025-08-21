<?php
/**
 * Casino Website - Main Index
 * Professional online casino platform
 */

// Start session
session_start();

// Include configuration
require_once 'config/database.php';

// Check maintenance mode
if (getSetting('maintenance_mode', '0') == '1' && !isset($_SESSION['admin_id'])) {
    $maintenance_message = getSetting('maintenance_message', 'Site is under maintenance. Please try again later.');
    include 'includes/maintenance.php';
    exit;
}

// Get site settings
$site_name = getSetting('site_name', SITE_NAME);
$site_description = getSetting('site_description', SITE_DESCRIPTION);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?> - Professional Crypto Casino</title>
    <meta name="description" content="<?php echo htmlspecialchars($site_description); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/games.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Preload critical assets -->
    <link rel="preload" href="assets/js/app.js" as="script">
    <link rel="preload" href="assets/css/style.css" as="style">
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-screen" class="loading-screen">
        <div class="loading-content">
            <div class="casino-logo">
                <i class="fas fa-dice"></i>
                <h2><?php echo htmlspecialchars($site_name); ?></h2>
            </div>
            <div class="loading-spinner"></div>
            <p>Loading amazing games...</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="#">
                <div class="brand-content">
                    <i class="fas fa-dice"></i>
                    <span><?php echo htmlspecialchars($site_name); ?></span>
                </div>
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Main Navigation -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">
                            <i class="fas fa-home"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#games">
                            <i class="fas fa-gamepad"></i>
                            <span>Games</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#promotions">
                            <i class="fas fa-gift"></i>
                            <span>Promotions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#vip">
                            <i class="fas fa-crown"></i>
                            <span>VIP</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#support">
                            <i class="fas fa-headset"></i>
                            <span>Support</span>
                        </a>
                    </li>
                </ul>
                
                <!-- User Actions -->
                <div class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- User Menu -->
                        <div class="nav-item dropdown">
                            <a class="nav-link user-menu" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="user-info">
                                    <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                    <small class="user-status">Online</small>
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="dashboard.php">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="wallet.php">
                                        <i class="fas fa-wallet"></i>
                                        <span>Wallet</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="profile.php">
                                        <i class="fas fa-user-edit"></i>
                                        <span>Profile</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="logout.php">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Logout</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Auth Buttons -->
                        <div class="auth-buttons">
                            <a class="btn btn-outline-primary" href="login.php">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Login</span>
                            </a>
                            <a class="btn btn-primary" href="register.php">
                                <i class="fas fa-user-plus"></i>
                                <span>Register</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="home" class="hero-section">
            <div class="container">
                <div class="row align-items-center min-vh-100">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold text-white mb-4">
                            Welcome to the Ultimate Crypto Casino
                        </h1>
                        <p class="lead text-light mb-4">
                            Experience the thrill of professional online gambling with instant crypto payments, 
                            provably fair games, and massive jackpots.
                        </p>
                        <div class="hero-buttons">
                            <a href="#games" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-play me-2"></i>Play Now
                            </a>
                            <a href="register.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Join Now
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-games-preview">
                            <div class="game-card active" data-game="crash">
                                <div class="game-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <h4>Crash</h4>
                                <p>Real-time multiplier game</p>
                            </div>
                            <div class="game-card" data-game="dice">
                                <div class="game-icon">
                                    <i class="fas fa-dice"></i>
                                </div>
                                <h4>Dice</h4>
                                <p>Classic dice rolling</p>
                            </div>
                            <div class="game-card" data-game="roulette">
                                <div class="game-icon">
                                    <i class="fas fa-circle"></i>
                                </div>
                                <h4>Roulette</h4>
                                <p>European roulette</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Games Section -->
        <section id="games" class="games-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title">Our Games</h2>
                        <p class="section-subtitle">Choose from our wide selection of provably fair games</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <!-- Crash Game -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="crash">
                            <div class="game-image">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="game-info">
                                <h4>Crash</h4>
                                <p>Real-time multiplier game with instant payouts</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">1,234</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2.5x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dice Game -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="dice">
                            <div class="game-image">
                                <i class="fas fa-dice"></i>
                            </div>
                            <div class="game-info">
                                <h4>Dice</h4>
                                <p>Classic dice rolling with customizable odds</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">856</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">99x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Roulette -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="roulette">
                            <div class="game-image">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="game-info">
                                <h4>Roulette</h4>
                                <p>European roulette with multiple betting options</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">567</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">35x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slots -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="slots">
                            <div class="game-image">
                                <i class="fas fa-slot-machine"></i>
                            </div>
                            <div class="game-info">
                                <h4>Slots</h4>
                                <p>Multiple slot machines with huge jackpots</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">2,341</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">1000x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Blackjack -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="blackjack">
                            <div class="game-image">
                                <i class="fas fa-spades"></i>
                            </div>
                            <div class="game-info">
                                <h4>Blackjack</h4>
                                <p>Classic card game against the dealer</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">423</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2.5x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Plinko -->
                    <div class="col-lg-4 col-md-6">
                        <div class="game-item" data-game="plinko">
                            <div class="game-image">
                                <i class="fas fa-circle-dot"></i>
                            </div>
                            <div class="game-info">
                                <h4>Plinko</h4>
                                <p>Ball drop game with exciting multipliers</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">789</span> playing
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">100x</span> max win
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section py-5 bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title text-white">Why Choose Us?</h2>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-item text-center">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4>Provably Fair</h4>
                            <p>All games are provably fair with transparent algorithms</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-item text-center">
                            <div class="feature-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h4>Instant Payments</h4>
                            <p>Get your winnings instantly with crypto payments</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-item text-center">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h4>24/7 Support</h4>
                            <p>Our support team is available 24/7 to help you</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-item text-center">
                            <div class="feature-icon">
                                <i class="fas fa-gift"></i>
                            </div>
                            <h4>VIP Rewards</h4>
                            <p>Earn rewards and bonuses as you play more</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5><?php echo htmlspecialchars($site_name); ?></h5>
                    <p>Professional online casino with crypto payments and provably fair games.</p>
                </div>
                <div class="col-lg-2">
                    <h6>Games</h6>
                    <ul class="list-unstyled">
                        <li><a href="#games">All Games</a></li>
                        <li><a href="games/crash.php">Crash</a></li>
                        <li><a href="games/dice.php">Dice</a></li>
                        <li><a href="games/roulette.php">Roulette</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6>Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="support.php">Help Center</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6>Connect With Us</h6>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chat Widget -->
    <div id="chat-widget" class="chat-widget">
        <div class="chat-toggle" onclick="toggleChat()">
            <i class="fas fa-comments"></i>
        </div>
        <div class="chat-container" id="chat-container">
            <div class="chat-header">
                <h6>Live Support</h6>
                <button onclick="toggleChat()" class="chat-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chat-messages" id="chat-messages">
                <div class="message system">
                    <p>Welcome! How can we help you today?</p>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" id="chat-input" placeholder="Type your message...">
                <button onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        // Initialize app
        document.addEventListener('DOMContentLoaded', function() {
            // Hide loading screen
            setTimeout(function() {
                document.getElementById('loading-screen').style.display = 'none';
            }, 2000);

            // Initialize game cards
            initializeGameCards();
            
            // Initialize chat
            initializeChat();
        });

        // Game card functionality
        function initializeGameCards() {
            const gameCards = document.querySelectorAll('.game-item');
            gameCards.forEach(card => {
                card.addEventListener('click', function() {
                    const game = this.dataset.game;
                    window.location.href = `games/${game}.php`;
                });
            });
        }

        // Chat functionality
        function initializeChat() {
            const chatInput = document.getElementById('chat-input');
            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
        }

        function toggleChat() {
            const container = document.getElementById('chat-container');
            container.classList.toggle('active');
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            
            if (message) {
                addMessage('user', message);
                input.value = '';
                
                // Simulate response
                setTimeout(function() {
                    addMessage('support', 'Thank you for your message. Our support team will get back to you soon.');
                }, 1000);
            }
        }

        function addMessage(type, text) {
            const messages = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            messageDiv.innerHTML = `<p>${text}</p>`;
            messages.appendChild(messageDiv);
            messages.scrollTop = messages.scrollHeight;
        }
    </script>
</body>
</html> 