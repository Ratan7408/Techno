<?php
/**
 * Bet API Endpoint
 * Handle bet placement with provably fair system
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
    $amount = floatval($input['amount'] ?? 0);
    $auto_cashout = floatval($input['auto_cashout'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    // Validate input
    if (empty($game)) {
        throw new Exception('Game type is required');
    }
    
    if ($amount <= 0) {
        throw new Exception('Invalid bet amount');
    }
    
    // Get user data
    $user = $auth->getCurrentUser();
    if (!$user) {
        throw new Exception('User not found');
    }
    
    if ($amount > $user['balance']) {
        throw new Exception('Insufficient balance');
    }
    
    // Get game settings
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM games WHERE slug = ? AND status = 'active'");
    $stmt->execute([$game]);
    $gameData = $stmt->fetch();
    
    if (!$gameData) {
        throw new Exception('Game not available');
    }
    
    if ($amount < $gameData['min_bet'] || $amount > $gameData['max_bet']) {
        throw new Exception('Bet amount must be between ' . $gameData['min_bet'] . ' and ' . $gameData['max_bet']);
    }
    
    // Generate provably fair seeds
    $server_seed = bin2hex(random_bytes(32));
    $client_seed = bin2hex(random_bytes(16));
    $nonce = time();
    
    // Create bet record
    $stmt = $pdo->prepare("
        INSERT INTO bets (user_id, game_id, bet_amount, server_seed, client_seed, nonce, game_data) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $game_data = json_encode([
        'auto_cashout' => $auto_cashout,
        'timestamp' => time()
    ]);
    
    $stmt->execute([$user_id, $gameData['id'], $amount, $server_seed, $client_seed, $nonce, $game_data]);
    $bet_id = $pdo->lastInsertId();
    
    // Deduct balance
    if (!$auth->updateBalance($user_id, $amount, 'subtract')) {
        throw new Exception('Failed to update balance');
    }
    
    // Create transaction record
    $stmt = $pdo->prepare("
        INSERT INTO transactions (user_id, type, amount, balance_before, balance_after, reference_id) 
        VALUES (?, 'bet', ?, ?, ?, ?)
    ");
    
    $balance_after = $user['balance'] - $amount;
    $stmt->execute([$user_id, $amount, $user['balance'], $balance_after, $bet_id]);
    
    // Update user stats
    $stmt = $pdo->prepare("
        UPDATE users 
        SET total_wagered = total_wagered + ? 
        WHERE id = ?
    ");
    $stmt->execute([$amount, $user_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Bet placed successfully',
        'bet_id' => $bet_id,
        'server_seed' => $server_seed,
        'client_seed' => $client_seed,
        'nonce' => $nonce,
        'new_balance' => $balance_after
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 