<?php
/**
 * Check Session API
 * Casino Website
 */

header('Content-Type: application/json');

session_start();
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

$response = [
    'logged_in' => false,
    'user' => null
];

if ($auth->isLoggedIn()) {
    $user = $auth->getCurrentUser();
    $response['logged_in'] = true;
    $response['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'balance' => $user['balance'],
        'vip_level' => $user['vip_level']
    ];
}

echo json_encode($response);
?> 