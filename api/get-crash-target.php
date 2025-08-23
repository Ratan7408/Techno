<?php
/**
 * Get Crash Target API
 * Returns admin-controlled crash target
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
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
    $pdo = getDBConnection();
    $gameControl = new GameControl($pdo);
    
    // Generate controlled crash target
    $target = $gameControl->generateCrashTarget();
    
    echo json_encode([
        'success' => true,
        'target' => $target,
        'timestamp' => time()
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to generate crash target',
        'error' => $e->getMessage()
    ]);
}
?>
