-- Casino Website Database Schema
-- Created for professional online casino platform

-- Users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `balance` decimal(15,8) DEFAULT 0.00000000,
  `bonus_balance` decimal(15,8) DEFAULT 0.00000000,
  `total_deposited` decimal(15,8) DEFAULT 0.00000000,
  `total_withdrawn` decimal(15,8) DEFAULT 0.00000000,
  `total_wagered` decimal(15,8) DEFAULT 0.00000000,
  `total_won` decimal(15,8) DEFAULT 0.00000000,
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by` varchar(20) DEFAULT NULL,
  `vip_level` int(11) DEFAULT 0,
  `vip_points` int(11) DEFAULT 0,
  `kyc_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `kyc_documents` text DEFAULT NULL,
  `two_factor_enabled` tinyint(1) DEFAULT 0,
  `two_factor_secret` varchar(32) DEFAULT NULL,
  `status` enum('active','suspended','banned') DEFAULT 'active',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `referral_code` (`referral_code`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin users table
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','moderator') DEFAULT 'admin',
  `permissions` text DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin
INSERT INTO `admins` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@casino.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Games table
CREATE TABLE `games` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `type` enum('crash','dice','roulette','slots','blackjack','poker','plinko','mines','tower') NOT NULL,
  `description` text DEFAULT NULL,
  `min_bet` decimal(10,8) DEFAULT 0.00000001,
  `max_bet` decimal(10,8) DEFAULT 1000.00000000,
  `house_edge` decimal(5,4) DEFAULT 0.0100,
  `status` enum('active','inactive','maintenance') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default games
INSERT INTO `games` (`name`, `slug`, `type`, `description`, `min_bet`, `max_bet`, `house_edge`) VALUES
('Crash', 'crash', 'crash', 'Real-time multiplier game', 0.00000001, 1000.00000000, 0.0100),
('Dice', 'dice', 'dice', 'Classic dice rolling game', 0.00000001, 1000.00000000, 0.0100),
('Roulette', 'roulette', 'roulette', 'European roulette', 0.00000001, 1000.00000000, 0.0270),
('Slots', 'slots', 'slots', 'Slot machine games', 0.00000001, 1000.00000000, 0.0400),
('Blackjack', 'blackjack', 'blackjack', 'Card game', 0.00000001, 1000.00000000, 0.0100),
('Poker', 'poker', 'poker', 'Texas Hold\'em poker', 0.00000001, 1000.00000000, 0.0200),
('Plinko', 'plinko', 'plinko', 'Ball drop game', 0.00000001, 1000.00000000, 0.0100),
('Mines', 'mines', 'mines', 'Minefield game', 0.00000001, 1000.00000000, 0.0100),
('Tower', 'tower', 'tower', 'Tower climbing game', 0.00000001, 1000.00000000, 0.0100);

-- Bets table
CREATE TABLE `bets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `bet_amount` decimal(15,8) NOT NULL,
  `win_amount` decimal(15,8) DEFAULT 0.00000000,
  `multiplier` decimal(10,4) DEFAULT 1.0000,
  `result` enum('win','loss','pending') DEFAULT 'pending',
  `game_data` text DEFAULT NULL,
  `server_seed` varchar(64) DEFAULT NULL,
  `client_seed` varchar(64) DEFAULT NULL,
  `nonce` bigint(20) DEFAULT NULL,
  `hash` varchar(64) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `game_id` (`game_id`),
  KEY `result` (`result`),
  KEY `created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Transactions table
CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` enum('deposit','withdrawal','bet','win','bonus','commission','refund') NOT NULL,
  `amount` decimal(15,8) NOT NULL,
  `currency` varchar(10) DEFAULT 'BTC',
  `balance_before` decimal(15,8) DEFAULT 0.00000000,
  `balance_after` decimal(15,8) DEFAULT 0.00000000,
  `status` enum('pending','completed','failed','cancelled') DEFAULT 'pending',
  `tx_hash` varchar(255) DEFAULT NULL,
  `reference_id` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `type` (`type`),
  KEY `status` (`status`),
  KEY `tx_hash` (`tx_hash`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Deposits table
CREATE TABLE `deposits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `amount` decimal(15,8) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `tx_hash` varchar(255) DEFAULT NULL,
  `confirmations` int(11) DEFAULT 0,
  `required_confirmations` int(11) DEFAULT 3,
  `status` enum('pending','confirmed','completed','failed') DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `tx_hash` (`tx_hash`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Withdrawals table
CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `amount` decimal(15,8) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `address` varchar(255) NOT NULL,
  `tx_hash` varchar(255) DEFAULT NULL,
  `fee` decimal(15,8) DEFAULT 0.00000000,
  `status` enum('pending','approved','rejected','completed','failed') DEFAULT 'pending',
  `admin_remarks` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `tx_hash` (`tx_hash`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Settings table
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO `settings` (`key`, `value`, `description`) VALUES
('site_name', 'Crypto Casino', 'Website name'),
('site_description', 'Professional online casino with crypto payments', 'Website description'),
('min_deposit', '0.0001', 'Minimum deposit amount'),
('max_deposit', '10', 'Maximum deposit amount'),
('min_withdrawal', '0.001', 'Minimum withdrawal amount'),
('max_withdrawal', '5', 'Maximum withdrawal amount'),
('withdrawal_fee', '0.0001', 'Withdrawal fee'),
('maintenance_mode', '0', 'Maintenance mode (0=off, 1=on)'),
('registration_enabled', '1', 'User registration enabled'),
('kyc_required', '0', 'KYC verification required'),
('chat_enabled', '1', 'Chat system enabled'),
('referral_bonus', '0.1', 'Referral bonus percentage'),
('vip_enabled', '1', 'VIP system enabled');

-- Chat messages table
CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `type` enum('user','admin','system') DEFAULT 'user',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `admin_id` (`admin_id`),
  KEY `created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User sessions table
CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `session_token` (`session_token`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications table
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `is_read` (`is_read`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- VIP levels table
CREATE TABLE `vip_levels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `level` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `min_wagered` decimal(15,8) NOT NULL,
  `cashback_percentage` decimal(5,2) DEFAULT 0.00,
  `bonus_percentage` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `level` (`level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default VIP levels
INSERT INTO `vip_levels` (`level`, `name`, `min_wagered`, `cashback_percentage`, `bonus_percentage`) VALUES
(0, 'Bronze', 0.00000000, 0.00, 0.00),
(1, 'Silver', 1.00000000, 1.00, 5.00),
(2, 'Gold', 10.00000000, 2.00, 10.00),
(3, 'Platinum', 100.00000000, 3.00, 15.00),
(4, 'Diamond', 1000.00000000, 5.00, 20.00),
(5, 'VIP', 10000.00000000, 10.00, 25.00); 