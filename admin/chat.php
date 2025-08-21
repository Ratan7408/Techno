<?php
/**
 * Live Chat Management Page
 * Casino Website Admin Panel
 */

session_start();
$auth_path = dirname(__DIR__) . '/includes/auth.php';
require_once $auth_path;

// Check if admin is logged in
if (!$auth->isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$admin_role = $_SESSION['admin_role'];
$pdo = getDBConnection();

$success = '';
$error = '';

// Handle chat actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $message_id = $_POST['message_id'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    $response = $_POST['response'] ?? '';
    
    if ($action === 'send_response' && $user_id && $response) {
        $stmt = $pdo->prepare("
            INSERT INTO chat_messages (user_id, admin_id, message, is_admin, created_at) 
            VALUES (?, ?, ?, 1, NOW())
        ");
        if ($stmt->execute([$user_id, $_SESSION['admin_id'], $response])) {
            $success = 'Response sent successfully';
        }
    }
}

// Get active chat sessions
$sql = "
    SELECT DISTINCT u.id, u.username, u.email, 
           MAX(cm.created_at) as last_message,
           COUNT(cm.id) as message_count,
           SUM(CASE WHEN cm.is_admin = 0 AND cm.read_at IS NULL THEN 1 ELSE 0 END) as unread_count
    FROM users u
    LEFT JOIN chat_messages cm ON u.id = cm.user_id
    WHERE cm.id IS NOT NULL
    GROUP BY u.id
    ORDER BY last_message DESC
";
$chat_sessions = $pdo->query($sql)->fetchAll();

// Get selected user's messages
$selected_user_id = $_GET['user_id'] ?? null;
$selected_user_messages = [];
$selected_user = null;

if ($selected_user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$selected_user_id]);
    $selected_user = $stmt->fetch();
    
    if ($selected_user) {
        $stmt = $pdo->prepare("
            SELECT cm.*, u.username 
            FROM chat_messages cm
            LEFT JOIN users u ON cm.user_id = u.id
            WHERE cm.user_id = ?
            ORDER BY cm.created_at ASC
        ");
        $stmt->execute([$selected_user_id]);
        $selected_user_messages = $stmt->fetchAll();
        
        // Mark messages as read
        $stmt = $pdo->prepare("UPDATE chat_messages SET read_at = NOW() WHERE user_id = ? AND is_admin = 0 AND read_at IS NULL");
        $stmt->execute([$selected_user_id]);
    }
}

// Get statistics
$stats = [];
$stats['total_sessions'] = count($chat_sessions);
$stats['unread_messages'] = $pdo->query("SELECT COUNT(*) FROM chat_messages WHERE is_admin = 0 AND read_at IS NULL")->fetchColumn();
$stats['total_messages'] = $pdo->query("SELECT COUNT(*) FROM chat_messages")->fetchColumn();
$stats['active_today'] = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM chat_messages WHERE DATE(created_at) = CURDATE()")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-sidebar {
            background: #343a40;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }
        
        .admin-content {
            margin-left: 250px;
            padding: 2rem;
        }
        
        .sidebar-header {
            background: #212529;
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #495057;
        }
        
        .sidebar-header h4 {
            color: #ffd700;
            margin: 0;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .nav-link {
            color: #adb5bd;
            padding: 0.75rem 1.5rem;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .nav-link:hover {
            color: #fff;
            background: rgba(255, 215, 0, 0.1);
        }
        
        .nav-link.active {
            color: #ffd700;
            background: rgba(255, 215, 0, 0.2);
            border-left: 3px solid #ffd700;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 0.5rem;
        }
        
        .page-header {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            color: #333;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .chat-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2rem;
            height: 70vh;
        }
        
        .chat-sessions {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .chat-sessions-header {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
        
        .chat-session {
            padding: 1rem;
            border-bottom: 1px solid #f8f9fa;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .chat-session:hover {
            background: #f8f9fa;
        }
        
        .chat-session.active {
            background: #e3f2fd;
            border-left: 3px solid #2196f3;
        }
        
        .chat-session-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .chat-session-name {
            font-weight: bold;
            color: #333;
        }
        
        .unread-badge {
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .chat-session-info {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .chat-messages {
            background: #fff;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .chat-header {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
            border-radius: 10px 10px 0 0;
        }
        
        .chat-messages-container {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
            max-height: 400px;
        }
        
        .message {
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
        }
        
        .message.user {
            justify-content: flex-start;
        }
        
        .message.admin {
            justify-content: flex-end;
        }
        
        .message-content {
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 15px;
            position: relative;
        }
        
        .message.user .message-content {
            background: #f1f3f4;
            color: #333;
        }
        
        .message.admin .message-content {
            background: #2196f3;
            color: white;
        }
        
        .message-time {
            font-size: 0.7rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        
        .chat-input {
            padding: 1rem;
            border-top: 1px solid #dee2e6;
            border-radius: 0 0 10px 10px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .no-chat-selected {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #6c757d;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-shield-alt me-2"></i>Admin Panel</h4>
        </div>
        <div class="sidebar-nav">
            <a href="index.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
            <a href="users.php" class="nav-link">
                <i class="fas fa-users"></i>Users
            </a>
            <a href="games.php" class="nav-link">
                <i class="fas fa-gamepad"></i>Games
            </a>
            <a href="transactions.php" class="nav-link">
                <i class="fas fa-exchange-alt"></i>Transactions
            </a>
            <a href="deposits.php" class="nav-link">
                <i class="fas fa-arrow-down"></i>Deposits
            </a>
            <a href="withdrawals.php" class="nav-link">
                <i class="fas fa-arrow-up"></i>Withdrawals
            </a>
            <a href="kyc.php" class="nav-link">
                <i class="fas fa-id-card"></i>KYC Verification
            </a>
            <a href="settings.php" class="nav-link">
                <i class="fas fa-cog"></i>Settings
            </a>
            <a href="reports.php" class="nav-link">
                <i class="fas fa-chart-bar"></i>Reports
            </a>
            <a href="chat.php" class="nav-link active">
                <i class="fas fa-comments"></i>Live Chat
            </a>
            <hr class="text-muted">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-comments me-2"></i>Live Chat Support
            </h1>
            <p class="text-muted">Manage customer support conversations</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon text-primary">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_sessions']); ?></div>
                <div class="stat-label">Active Sessions</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['unread_messages']); ?></div>
                <div class="stat-label">Unread Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-info">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_messages']); ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['active_today']); ?></div>
                <div class="stat-label">Active Today</div>
            </div>
        </div>

        <!-- Chat Interface -->
        <div class="chat-container">
            <!-- Chat Sessions -->
            <div class="chat-sessions">
                <div class="chat-sessions-header">
                    <i class="fas fa-users me-2"></i>Active Sessions
                </div>
                <?php if (empty($chat_sessions)): ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-comments" style="font-size: 2rem;"></i>
                        <p class="mt-2">No active chat sessions</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($chat_sessions as $session): ?>
                        <div class="chat-session <?php echo $selected_user_id == $session['id'] ? 'active' : ''; ?>" 
                             onclick="window.location.href='?user_id=<?php echo $session['id']; ?>'">
                            <div class="chat-session-header">
                                <div class="chat-session-name"><?php echo htmlspecialchars($session['username']); ?></div>
                                <?php if ($session['unread_count'] > 0): ?>
                                    <div class="unread-badge"><?php echo $session['unread_count']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="chat-session-info">
                                <div><?php echo htmlspecialchars($session['email']); ?></div>
                                <div><?php echo $session['message_count']; ?> messages</div>
                                <div>Last: <?php echo date('M j, H:i', strtotime($session['last_message'])); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Chat Messages -->
            <div class="chat-messages">
                <?php if ($selected_user): ?>
                    <div class="chat-header">
                        <h6 class="mb-0">
                            <i class="fas fa-user me-2"></i>
                            Chat with <?php echo htmlspecialchars($selected_user['username']); ?>
                        </h6>
                        <small class="text-muted"><?php echo htmlspecialchars($selected_user['email']); ?></small>
                    </div>
                    
                    <div class="chat-messages-container">
                        <?php if (empty($selected_user_messages)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-comment-slash" style="font-size: 2rem;"></i>
                                <p class="mt-2">No messages yet</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($selected_user_messages as $message): ?>
                                <div class="message <?php echo $message['is_admin'] ? 'admin' : 'user'; ?>">
                                    <div class="message-content">
                                        <div><?php echo nl2br(htmlspecialchars($message['message'])); ?></div>
                                        <div class="message-time">
                                            <?php echo date('M j, H:i', strtotime($message['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <form method="POST" class="chat-input">
                        <input type="hidden" name="action" value="send_response">
                        <input type="hidden" name="user_id" value="<?php echo $selected_user['id']; ?>">
                        <div class="input-group">
                            <textarea class="form-control" name="response" rows="2" placeholder="Type your response..." required></textarea>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="no-chat-selected">
                        <div class="text-center">
                            <i class="fas fa-comments" style="font-size: 3rem; color: #dee2e6;"></i>
                            <p class="mt-3">Select a chat session to start messaging</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-scroll to bottom of messages
        const messagesContainer = document.querySelector('.chat-messages-container');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
        
        // Auto-refresh every 30 seconds
        setInterval(function() {
            if (window.location.search.includes('user_id=')) {
                window.location.reload();
            }
        }, 30000);
    </script>
</body>
</html> 