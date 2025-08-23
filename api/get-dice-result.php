<?php
/**
 * Get Dice Result API
 * Returns admin-controlled dice result
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Use absolute path to ensure it works from any directory
$config_path = dirname(__DIR__) . '/config/database.php';
require_once $config_path;
$game_control_path = dirname(__DIR__) . '/includes/game-control.php';
require_once $game_control_path;

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $target = intval($input['target'] ?? 50);
    $condition = $input['condition'] ?? 'over';
    
    // Validate input
    if ($target < 1 || $target > 99) {
        throw new Exception('Invalid target value');
    }
    
    if (!in_array($condition, ['over', 'under'])) {
        throw new Exception('Invalid condition');
    }
    
    $pdo = getDBConnection();
    $gameControl = new GameControl($pdo);
    
    // Generate controlled dice result
    $result = $gameControl->generateDiceResult($target, $condition);
    
    echo json_encode([
        'success' => true,
        'result' => $result,
        'target' => $target,
        'condition' => $condition,
        'timestamp' => time()
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
