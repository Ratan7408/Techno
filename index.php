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
    <title><?php echo htmlspecialchars($site_name); ?> - Premium Online Casino & Gaming Platform</title>
    <meta name="description" content="Experience the ultimate online casino with premium games, instant payouts, and exclusive VIP rewards. Licensed and regulated gaming platform.">
    <meta name="keywords" content="online casino, crypto casino, slots, blackjack, roulette, live dealer, VIP rewards, instant payouts">
    <meta property="og:title" content="<?php echo htmlspecialchars($site_name); ?> - Premium Online Casino">
    <meta property="og:description" content="Join thousands of players enjoying premium casino games with instant crypto payouts.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $_SERVER['REQUEST_URI']; ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($site_name); ?> - Premium Online Casino">
    <meta name="twitter:description" content="Premium online casino with exclusive games and VIP rewards.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/games.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Preload critical assets -->
    <link rel="preload" href="assets/js/app.js" as="script">
    <link rel="preload" href="assets/css/style.css" as="style">
    
    <style>
        :root {
            --primary-gold: #ffd700;
            --secondary-gold: #ffed4e;
            --dark-bg: #0a0a0a;
            --card-bg: rgba(255, 255, 255, 0.05);
            --text-light: #ffffff;
            --text-muted: #888888;
            --gradient-primary: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            --gradient-dark: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            --shadow-glow: 0 0 30px rgba(255, 215, 0, 0.3);
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
                 body {
             background: #000000;
             color: var(--text-light);
             overflow-x: hidden;
         }
        
        .navbar {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            padding: 1rem 0;
        }
        
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            background: transparent;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 215, 0, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .navbar-collapse {
            transition: all 0.3s ease;
        }
        
        .navbar-collapse.collapsing {
            transition: height 0.35s ease;
        }
        
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(10, 10, 10, 0.98);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 215, 0, 0.2);
                border-radius: 15px;
                margin-top: 1rem;
                padding: 1rem;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                z-index: 1000;
            }
            
            .navbar-nav {
                gap: 0.5rem;
            }
            
            .nav-link {
                padding: 0.75rem 1rem !important;
                border-radius: 8px;
                margin: 0.25rem 0;
            }
            
            .auth-buttons {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                margin-top: 1rem;
            }
            
            .auth-buttons .btn {
                width: 100%;
                text-align: center;
            }
            
            .navbar-nav .navbar-nav {
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid rgba(255, 215, 0, 0.2);
            }
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
        }
        
        .brand-content {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .brand-content i {
            color: var(--primary-gold);
            font-size: 2rem;
        }
        
        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            margin: 0 0.25rem;
        }
        
        .nav-link:hover {
            color: var(--primary-gold) !important;
            background: rgba(255, 215, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .nav-link i {
            margin-right: 0.5rem;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
            background: linear-gradient(135deg, #ffed4e 0%, #ffd700 100%);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary-gold);
            color: var(--primary-gold);
            background: transparent;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-gold);
            color: #000;
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }
        
        /* User Menu Styling */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem !important;
            border-radius: 12px;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .username {
            font-weight: 600;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .user-balance {
            color: var(--primary-gold);
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        
        
                 .game-item {
             background: linear-gradient(145deg, #1a1a2e, #16213e);
             border: 1px solid rgba(255, 215, 0, 0.3);
             border-radius: 15px;
             padding: 1.25rem 0.75rem;
             text-align: center;
             transition: all 0.3s ease;
             cursor: pointer;
             position: relative;
             overflow: hidden;
             height: 300px;
             display: flex;
             flex-direction: column;
             justify-content: space-between;
         }
        
        .game-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .game-item:hover::before {
            left: 100%;
        }
        
        .game-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
            border-color: var(--primary-gold);
            background: linear-gradient(145deg, #2a2a4e, #26315e);
            cursor: pointer;
        }
        
        .game-item:active {
            transform: translateY(-2px) scale(1.01);
        }
        
                 .game-image {
             width: 65px;
             height: 65px;
             background: var(--gradient-primary);
             border-radius: 50%;
             display: flex;
             align-items: center;
             justify-content: center;
             margin: 0 auto 0.75rem;
             font-size: 1.6rem;
             color: #000;
             box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
         }
        
                 .game-info h4 {
             font-weight: 700;
             margin-bottom: 0.4rem;
             color: var(--text-light);
             font-size: 0.95rem;
         }
         
         .game-info p {
             color: var(--text-muted);
             margin-bottom: 0.6rem;
             font-size: 0.75rem;
         }
        
                 .game-stats {
             display: flex;
             justify-content: space-around;
             gap: 0.5rem;
             margin-bottom: 0.6rem;
         }
        
        .stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-muted);
            font-size: 0.75rem;
        }
        
        .stat i {
            color: var(--primary-gold);
            margin-bottom: 0.25rem;
            font-size: 0.8rem;
        }
        
        .section-title {
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 0%, #ffd700 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 3rem;
        }
        
        
        
                 .loading-screen {
             position: fixed;
             top: 0;
             left: 0;
             width: 100%;
             height: 100%;
             background: #000000;
             display: flex;
             align-items: center;
             justify-content: center;
             z-index: 9999;
         }
        
        .loading-content {
            text-align: center;
        }
        
        .casino-logo {
            margin-bottom: 2rem;
        }
        
        .casino-logo i {
            font-size: 4rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .casino-logo h2 {
            font-weight: 800;
            color: var(--text-light);
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 215, 0, 0.3);
            border-top: 3px solid var(--primary-gold);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        
        
        
        
        .badge {
            font-weight: 600;
            border-radius: 8px;
        }
        
        .badge.bg-warning {
            background: var(--gradient-primary) !important;
            color: #000 !important;
        }
        
        .game-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: linear-gradient(45deg, #ff4444, #ff6666);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            z-index: 2;
        }
        
        .hot-badge {
            background: linear-gradient(45deg, #ff8800, #ffaa00);
        }
        
                 .play-button {
             background: var(--gradient-primary);
             border: none;
             color: #000;
             padding: 0.5rem 1rem;
             border-radius: 18px;
             font-weight: 600;
             font-size: 0.8rem;
             cursor: pointer;
             transition: all 0.3s ease;
             box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
             margin-top: auto;
             width: 100%;
             min-height: 40px;
         }
        
        .play-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
            background: linear-gradient(135deg, #ffed4e 0%, #ffd700 100%);
        }
        
                 @media (max-width: 768px) {
             .display-4 {
                 font-size: 2.5rem;
             }
             
             .section-title {
                 font-size: 2rem;
             }
             
             .hero-buttons .btn {
                 width: 100%;
                 margin-right: 0;
             }
             
             .chat-container {
                 width: 300px;
                 right: -50px;
             }
             
             .hero-stats {
                 padding: 0.75rem;
             }
             
             .stat-item h3 {
                 font-size: 1.3rem;
             }
             
             .stat-item small {
                 font-size: 0.7rem;
             }
             
             .navbar-brand {
                 font-size: 1.2rem;
             }
             
             .brand-content i {
                 font-size: 1.5rem;
             }
             
             .game-item {
                 height: 260px;
                 padding: 1rem 0.5rem;
             }
             
             .game-image {
                 width: 55px;
                 height: 55px;
                 font-size: 1.4rem;
             }
             
             .game-info h4 {
                 font-size: 0.85rem;
             }
             
             .game-info p {
                 font-size: 0.7rem;
             }
             
             .play-button {
                 padding: 0.4rem 0.8rem;
                 font-size: 0.75rem;
                 min-height: 35px;
             }
         }
    </style>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
                                    <small class="user-balance"><?php echo number_format($_SESSION['balance'], 8); ?> BTC</small>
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
     <main style="padding-top: 80px;">

        <!-- Games Section -->
        <section id="games" class="games-section py-5">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-4">
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! You're logged in and ready to play.
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-title">Premium Casino Games</h2>
                        <p class="section-subtitle">Experience the most advanced gaming platform with exclusive titles and massive jackpots</p>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <div class="alert alert-info mt-3" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Login Required:</strong> Please <a href="login.php" class="alert-link">login</a> or <a href="register.php" class="alert-link">register</a> to play these games.
                            </div>
                        <?php endif; ?>
                        <div class="mt-4">
                            <span class="badge bg-warning text-dark px-3 py-2 me-2">
                                <i class="fas fa-star me-1"></i>Exclusive Games
                            </span>
                            <span class="badge bg-success px-3 py-2 me-2">
                                <i class="fas fa-trophy me-1"></i>Massive Jackpots
                            </span>
                            <span class="badge bg-info px-3 py-2">
                                <i class="fas fa-bolt me-1"></i>Instant Payouts
                            </span>
                        </div>
                    </div>
                </div>
                
                                 <div class="row g-3">
                                         <!-- Crash Game -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="crash">
                            <div class="game-badge hot-badge">HOT</div>
                            <div class="game-image">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="game-info">
                                <h4>Crash</h4>
                                <p>Real-time multiplier game</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">1,234</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2.5x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Dice Game -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="dice">
                            <div class="game-image">
                                <i class="fas fa-dice"></i>
                            </div>
                            <div class="game-info">
                                <h4>Dice</h4>
                                <p>Classic dice rolling</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">856</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">99x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Roulette -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="roulette">
                            <div class="game-image">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="game-info">
                                <h4>Roulette</h4>
                                <p>European roulette</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">567</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">35x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Slots -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="slots">
                            <div class="game-image">
                                <i class="fas fa-slot-machine"></i>
                            </div>
                            <div class="game-info">
                                <h4>Slots</h4>
                                <p>Multiple slot machines</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">2,341</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">1000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Blackjack -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="blackjack">
                            <div class="game-image">
                                <i class="fas fa-spades"></i>
                            </div>
                            <div class="game-info">
                                <h4>Blackjack</h4>
                                <p>Classic card game</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">423</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2.5x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Plinko -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="plinko">
                            <div class="game-image">
                                <i class="fas fa-circle-dot"></i>
                            </div>
                            <div class="game-info">
                                <h4>Plinko</h4>
                                <p>Ball drop game</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">789</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">100x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Poker -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="poker">
                            <div class="game-image">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="game-info">
                                <h4>Poker</h4>
                                <p>Texas Hold'em</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">654</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">50x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Baccarat -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="baccarat">
                            <div class="game-image">
                                <i class="fas fa-diamond"></i>
                            </div>
                            <div class="game-info">
                                <h4>Baccarat</h4>
                                <p>High stakes game</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">321</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">8x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Keno -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="keno">
                            <div class="game-image">
                                <i class="fas fa-dot-circle"></i>
                            </div>
                            <div class="game-info">
                                <h4>Keno</h4>
                                <p>Number selection</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">445</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">75x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Mines -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="mines">
                            <div class="game-image">
                                <i class="fas fa-bomb"></i>
                            </div>
                            <div class="game-info">
                                <h4>Mines</h4>
                                <p>Avoid the bombs</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">567</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">25x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Tower -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="tower">
                            <div class="game-image">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="game-info">
                                <h4>Tower</h4>
                                <p>Climb to the top</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">234</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">1000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Limbo -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="limbo">
                            <div class="game-badge">NEW</div>
                            <div class="game-image">
                                <i class="fas fa-infinity"></i>
                            </div>
                            <div class="game-info">
                                <h4>Limbo</h4>
                                <p>Set your multiplier</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">789</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">∞</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Wheel -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="wheel">
                            <div class="game-image">
                                <i class="fas fa-circle-notch"></i>
                            </div>
                            <div class="game-info">
                                <h4>Wheel</h4>
                                <p>Spin to win</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">1,123</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">100x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- ActionMoney EGT -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="actionmoney">
                            <div class="game-badge hot-badge">NEW</div>
                            <div class="game-image">
                                <i class="fas fa-slot-machine"></i>
                            </div>
                            <div class="game-info">
                                <h4>ActionMoney EGT</h4>
                                <p>Premium EGT slots</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">1,567</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">5000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Admiral Nelson -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="admiral">
                            <div class="game-image">
                                <i class="fas fa-anchor"></i>
                            </div>
                            <div class="game-info">
                                <h4>Admiral Nelson</h4>
                                <p>Naval adventure slots</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">892</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2500x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Africa -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="africa">
                            <div class="game-image">
                                <i class="fas fa-globe-africa"></i>
                            </div>
                            <div class="game-info">
                                <h4>Africa</h4>
                                <p>Safari adventure slots</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">756</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">3000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Africa Run -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="africarun">
                            <div class="game-image">
                                <i class="fas fa-running"></i>
                            </div>
                            <div class="game-info">
                                <h4>Africa Run</h4>
                                <p>Wild running adventure</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">634</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">2000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>

                                         <!-- Age of Egypt -->
                     <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="game-item" data-game="ageofegypt">
                            <div class="game-image">
                                <i class="fas fa-landmark"></i>
                            </div>
                            <div class="game-info">
                                <h4>Age of Egypt</h4>
                                <p>Ancient Egyptian slots</p>
                                <div class="game-stats">
                                    <span class="stat">
                                        <i class="fas fa-users"></i>
                                        <span class="player-count">1,123</span>
                                    </span>
                                    <span class="stat">
                                        <i class="fas fa-trophy"></i>
                                        <span class="max-win">4000x</span>
                                    </span>
                                </div>
                                <button class="play-button">
                                    <i class="fas fa-play me-2"></i>PLAY NOW
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

             </main>

    

    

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
             
             // Initialize navbar collapse
             initializeNavbar();
         });
        
        // Navbar functionality
        function initializeNavbar() {
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            // Ensure navbar is collapsed by default on mobile
            if (window.innerWidth < 992) {
                navbarCollapse.classList.remove('show');
            }
            
            // Close navbar when clicking on a nav link
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        }
                    }
                });
            });
        }

                 // Game card functionality
         function initializeGameCards() {
             const gameCards = document.querySelectorAll('.game-item');
             const playButtons = document.querySelectorAll('.play-button');
             
             // Handle card clicks
             gameCards.forEach(card => {
                 card.addEventListener('click', function(e) {
                     // Don't trigger if clicking on play button
                     if (e.target.closest('.play-button')) {
                         return;
                     }
                     const game = this.dataset.game;
                     window.location.href = `games/${game}.php`;
                 });
             });
             
             // Handle play button clicks
             playButtons.forEach(button => {
                 button.addEventListener('click', function(e) {
                     e.stopPropagation();
                     const gameCard = this.closest('.game-item');
                     const game = gameCard.dataset.game;
                     
                     // Add loading effect
                     this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>LOADING...';
                     this.disabled = true;
                     
                     // Simulate loading and redirect
                     setTimeout(() => {
                         window.location.href = `games/${game}.php`;
                     }, 500);
                 });
             });
         }

        
    </script>
</body>
</html> 