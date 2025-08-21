<?php
/**
 * Cashout API Endpoint
 * Handle bet cashout with win calculations
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Use absolute path to ensure it works from any directory
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;
// Use absolute path to ensure it works from any directory
$config_path = dirname(__DIR__) . '/config/database.php';
require_once $config_path;

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $game = $input['game'] ?? '';
    $multiplier = floatval($input['multiplier'] ?? 0);
    $bet_id = intval($input['bet_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    // Validate input
    if (empty($game)) {
        throw new Exception('Game type is required');
    }
    
    if ($multiplier <= 1) {
        throw new Exception('Invalid multiplier');
    }
    
    if ($bet_id <= 0) {
        throw new Exception('Invalid bet ID');
    }
    
    $pdo = getDBConnection();
    
    // Get bet information
    $stmt = $pdo->prepare("
        SELECT b.*, g.house_edge 
        FROM bets b 
        JOIN games g ON b.game_id = g.id 
        WHERE b.id = ? AND b.user_id = ? AND b.result = 'pending'
    ");
    $stmt->execute([$bet_id, $user_id]);
    $bet = $stmt->fetch();
    
    if (!$bet) {
        throw new Exception('Bet not found or already processed');
    }
    
    // Calculate win amount
    $win_amount = $bet['bet_amount'] * $multiplier;
    
    // Apply house edge
    $house_edge = $bet['house_edge'];
    $final_win_amount = $win_amount * (1 - $house_edge);
    
    // Update bet result
    $stmt = $pdo->prepare("
        UPDATE bets 
        SET result = 'win', win_amount = ?, multiplier = ?, updated_at = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$final_win_amount, $multiplier, $bet_id]);
    
    // Add winnings to balance
    if (!$auth->updateBalance($user_id, $final_win_amount, 'add')) {
        throw new Exception('Failed to update balance');
    }
    
    // Get updated user balance
    $user = $auth->getCurrentUser();
    
    // Create transaction record
    $stmt = $pdo->prepare("
        INSERT INTO transactions (user_id, type, amount, balance_before, balance_after, reference_id, description) 
        VALUES (?, 'win', ?, ?, ?, ?, ?)
    ");
    
    $balance_before = $user['balance'] - $final_win_amount;
    $description = "Won {$final_win_amount} BTC at {$multiplier}x in {$game}";
    
    $stmt->execute([$user_id, $final_win_amount, $balance_before, $user['balance'], $bet_id, $description]);
    
    // Update user stats
    $stmt = $pdo->prepare("
        UPDATE users 
        SET total_won = total_won + ? 
        WHERE id = ?
    ");
    $stmt->execute([$final_win_amount, $user_id]);
    
    // Check for VIP level upgrade
    $this->checkVIPUpgrade($user_id);
    
    echo json_encode([
        'success' => true,
        'message' => 'Cashout successful',
        'win_amount' => $final_win_amount,
        'multiplier' => $multiplier,
        'new_balance' => $user['balance']
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Check and upgrade VIP level
 */
function checkVIPUpgrade($user_id) {
    try {
        $pdo = getDBConnection();
        
        // Get user's total wagered
        $stmt = $pdo->prepare("SELECT total_wagered FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (!$user) return;
        
        // Get VIP levels
        $stmt = $pdo->prepare("SELECT * FROM vip_levels ORDER BY level DESC");
        $stmt->execute();
        $vip_levels = $stmt->fetchAll();
        
        $new_vip_level = 0;
        foreach ($vip_levels as $level) {
            if ($user['total_wagered'] >= $level['min_wagered']) {
                $new_vip_level = $level['level'];
                break;
            }
        }
        
        // Update VIP level if changed
        $stmt = $pdo->prepare("UPDATE users SET vip_level = ? WHERE id = ?");
        $stmt->execute([$new_vip_level, $user_id]);
        
    } catch (Exception $e) {
        error_log("VIP upgrade error: " . $e->getMessage());
    }
}
?> 