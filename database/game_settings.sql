-- Game Settings Table for Admin Control
CREATE TABLE IF NOT EXISTS `game_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default game settings
INSERT INTO `game_settings` (`setting_key`, `value`, `description`) VALUES
('crash_target', '', 'Crash game target multiplier (empty for random)'),
('dice_result', '', 'Dice game result (empty for random)'),
('crash_win_rate', '50', 'Crash game win rate percentage'),
('dice_win_rate', '50', 'Dice game win rate percentage'),
('crash_force_result', 'random', 'Force crash result (win/lose/random)'),
('dice_force_result', 'random', 'Force dice result (win/lose/random)'),
('roulette_win_rate', '50', 'Roulette game win rate percentage'),
('slots_win_rate', '50', 'Slots game win rate percentage'),
('blackjack_win_rate', '50', 'Blackjack game win rate percentage'),
('poker_win_rate', '50', 'Poker game win rate percentage'),
('plinko_win_rate', '50', 'Plinko game win rate percentage'),
('mines_win_rate', '50', 'Mines game win rate percentage'),
('tower_win_rate', '50', 'Tower game win rate percentage');
