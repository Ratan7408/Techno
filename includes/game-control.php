<?php
/**
 * Game Control Helper Class
 * Manages admin-controlled game outputs and results
 */

class GameControl {
    private $pdo;
    private $settings = [];
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->loadSettings();
    }
    
    /**
     * Load all game settings from database
     */
    private function loadSettings() {
        $stmt = $this->pdo->query("SELECT setting_key, value FROM game_settings");
        while ($row = $stmt->fetch()) {
            $this->settings[$row['setting_key']] = $row['value'];
        }
    }
    
    /**
     * Get a specific setting value
     */
    public function getSetting($key, $default = null) {
        return $this->settings[$key] ?? $default;
    }
    
    /**
     * Update a setting value
     */
    public function updateSetting($key, $value) {
        $stmt = $this->pdo->prepare("
            INSERT INTO game_settings (setting_key, value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE value = ?
        ");
        return $stmt->execute([$key, $value, $value]);
    }
    
    /**
     * Generate controlled crash target
     */
    public function generateCrashTarget() {
        $forcedTarget = $this->getSetting('crash_target');
        $forceResult = $this->getSetting('crash_force_result', 'random');
        
        // If admin has set a specific target, use it
        if (!empty($forcedTarget) && is_numeric($forcedTarget)) {
            return floatval($forcedTarget);
        }
        
        // If admin wants to force win/lose
        if ($forceResult === 'win') {
            // Generate a high multiplier (2x-10x)
            return 2.0 + (mt_rand() / mt_getrandmax()) * 8.0;
        } elseif ($forceResult === 'lose') {
            // Generate a low multiplier (1.01x-1.5x)
            return 1.01 + (mt_rand() / mt_getrandmax()) * 0.49;
        }
        
        // Default random generation with win rate control
        $winRate = floatval($this->getSetting('crash_win_rate', 50));
        $random = mt_rand() / mt_getrandmax() * 100;
        
        if ($random <= $winRate) {
            // Generate winning multiplier (2x-50x)
            return 2.0 + (mt_rand() / mt_getrandmax()) * 48.0;
        } else {
            // Generate losing multiplier (1.01x-1.99x)
            return 1.01 + (mt_rand() / mt_getrandmax()) * 0.98;
        }
    }
    
    /**
     * Generate controlled dice result
     */
    public function generateDiceResult($target, $condition) {
        $forcedResult = $this->getSetting('dice_result');
        $forceResult = $this->getSetting('dice_force_result', 'random');
        
        // If admin has set a specific result, use it
        if (!empty($forcedResult) && is_numeric($forcedResult)) {
            return intval($forcedResult);
        }
        
        // If admin wants to force win/lose
        if ($forceResult === 'win') {
            if ($condition === 'over') {
                // Generate result above target
                return $target + mt_rand(1, 100 - $target);
            } else {
                // Generate result below target
                return mt_rand(1, $target - 1);
            }
        } elseif ($forceResult === 'lose') {
            if ($condition === 'over') {
                // Generate result below target
                return mt_rand(1, $target);
            } else {
                // Generate result above target
                return $target + mt_rand(1, 100 - $target);
            }
        }
        
        // Default random generation with win rate control
        $winRate = floatval($this->getSetting('dice_win_rate', 50));
        $random = mt_rand() / mt_getrandmax() * 100;
        
        if ($random <= $winRate) {
            // Generate winning result
            if ($condition === 'over') {
                return $target + mt_rand(1, 100 - $target);
            } else {
                return mt_rand(1, $target - 1);
            }
        } else {
            // Generate losing result
            if ($condition === 'over') {
                return mt_rand(1, $target);
            } else {
                return $target + mt_rand(1, 100 - $target);
            }
        }
    }
    
    /**
     * Check if a dice result is a win
     */
    public function checkDiceWin($result, $target, $condition) {
        if ($condition === 'over') {
            return $result > $target;
        } else {
            return $result < $target;
        }
    }
    
    /**
     * Generate controlled roulette result
     */
    public function generateRouletteResult() {
        $winRate = floatval($this->getSetting('roulette_win_rate', 50));
        $random = mt_rand() / mt_getrandmax() * 100;
        
        if ($random <= $winRate) {
            // Generate winning number (0-36)
            return mt_rand(0, 36);
        } else {
            // Generate losing number (0-36)
            return mt_rand(0, 36);
        }
    }
    
    /**
     * Generate controlled slots result
     */
    public function generateSlotsResult() {
        $winRate = floatval($this->getSetting('slots_win_rate', 50));
        $random = mt_rand() / mt_getrandmax() * 100;
        
        $symbols = ['🍒', '🍊', '🍋', '🍇', '💎', '7️⃣'];
        
        if ($random <= $winRate) {
            // Generate winning combination
            $winningSymbols = ['💎', '7️⃣', '7️⃣', '7️⃣'];
            return $winningSymbols;
        } else {
            // Generate losing combination
            $losingSymbols = ['🍒', '🍊', '🍋', '🍇'];
            return $losingSymbols;
        }
    }
    
    /**
     * Get game statistics
     */
    public function getGameStats($gameType, $hours = 24) {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total_bets,
                SUM(bet_amount) as total_wagered,
                SUM(CASE WHEN result = 'win' THEN win_amount ELSE 0 END) as total_won,
                COUNT(CASE WHEN result = 'win' THEN 1 END) as wins,
                COUNT(CASE WHEN result = 'loss' THEN 1 END) as losses
            FROM bets b
            JOIN games g ON b.game_id = g.id
            WHERE g.type = ? 
            AND b.created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
        ");
        $stmt->execute([$gameType, $hours]);
        return $stmt->fetch();
    }
    
    /**
     * Clear forced settings
     */
    public function clearForcedSettings($gameType) {
        $this->updateSetting("{$gameType}_force_result", 'random');
        if ($gameType === 'crash') {
            $this->updateSetting('crash_target', '');
        } elseif ($gameType === 'dice') {
            $this->updateSetting('dice_result', '');
        }
    }
    
    /**
     * Get all current settings
     */
    public function getAllSettings() {
        return $this->settings;
    }
}
?>
