<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Maintenance - <?php echo htmlspecialchars($site_name); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        
        .maintenance-container {
            max-width: 600px;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .maintenance-icon {
            font-size: 4rem;
            color: #ffd700;
            margin-bottom: 2rem;
            animation: pulse 2s infinite;
        }
        
        .maintenance-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .maintenance-message {
            font-size: 1.2rem;
            color: #ffffff;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .maintenance-info {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .maintenance-info h3 {
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .maintenance-info p {
            color: #cccccc;
            margin-bottom: 0.5rem;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 50%;
            color: #ffd700;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            background: #ffd700;
            color: #000;
            transform: translateY(-2px);
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @media (max-width: 768px) {
            .maintenance-container {
                margin: 1rem;
                padding: 1.5rem;
            }
            
            .maintenance-title {
                font-size: 2rem;
            }
            
            .maintenance-message {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="maintenance-container">
        <div class="maintenance-icon">
            🔧
        </div>
        
        <h1 class="maintenance-title">Site Maintenance</h1>
        
        <p class="maintenance-message">
            <?php echo htmlspecialchars($maintenance_message); ?>
        </p>
        
        <div class="maintenance-info">
            <h3>What's happening?</h3>
            <p>We're currently performing scheduled maintenance to improve your gaming experience.</p>
            <p>This includes:</p>
            <ul style="text-align: left; margin-left: 2rem; color: #cccccc;">
                <li>System updates and optimizations</li>
                <li>Security enhancements</li>
                <li>New features implementation</li>
                <li>Performance improvements</li>
            </ul>
        </div>
        
        <div class="maintenance-info">
            <h3>Stay Connected</h3>
            <p>Follow us on social media for updates and announcements.</p>
            
            <div class="social-links">
                <a href="#" class="social-link" title="Twitter">
                    <span style="font-size: 1.5rem;">🐦</span>
                </a>
                <a href="#" class="social-link" title="Telegram">
                    <span style="font-size: 1.5rem;">📱</span>
                </a>
                <a href="#" class="social-link" title="Discord">
                    <span style="font-size: 1.5rem;">🎮</span>
                </a>
                <a href="#" class="social-link" title="Instagram">
                    <span style="font-size: 1.5rem;">📸</span>
                </a>
            </div>
        </div>
        
        <p style="color: #888888; font-size: 0.9rem; margin-top: 2rem;">
            Thank you for your patience. We'll be back soon with an even better experience!
        </p>
    </div>
</body>
</html> 