<?php
/**
 * Deposits Management Page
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

// Handle deposit actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $deposit_id = $_POST['deposit_id'] ?? '';
    
    if ($action && $deposit_id) {
        switch ($action) {
            case 'approve':
                // Start transaction
                $pdo->beginTransaction();
                try {
                    // Get deposit info
                    $stmt = $pdo->prepare("SELECT * FROM deposits WHERE id = ?");
                    $stmt->execute([$deposit_id]);
                    $deposit = $stmt->fetch();
                    
                    if ($deposit && $deposit['status'] === 'pending') {
                        // Update deposit status
                        $stmt = $pdo->prepare("UPDATE deposits SET status = 'completed' WHERE id = ?");
                        $stmt->execute([$deposit_id]);
                        
                        // Add to user balance
                        $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                        $stmt->execute([$deposit['amount'], $deposit['user_id']]);
                        
                        // Create transaction record
                        $stmt = $pdo->prepare("
                            INSERT INTO transactions (user_id, type, amount, currency, status, reference_id, description) 
                            VALUES (?, 'deposit', ?, ?, 'completed', ?, ?)
                        ");
                        $stmt->execute([
                            $deposit['user_id'],
                            $deposit['amount'],
                            $deposit['currency'],
                            $deposit['id'],
                            'Deposit approved by admin'
                        ]);
                        
                        $pdo->commit();
                        $success = 'Deposit approved and user balance updated';
                    } else {
                        throw new Exception('Deposit not found or already processed');
                    }
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = 'Error processing deposit: ' . $e->getMessage();
                }
                break;
                
            case 'reject':
                $stmt = $pdo->prepare("UPDATE deposits SET status = 'failed' WHERE id = ?");
                if ($stmt->execute([$deposit_id])) {
                    $success = 'Deposit rejected successfully';
                }
                break;
        }
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$currency_filter = $_GET['currency'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Build query
$where_conditions = [];
$params = [];

if ($search) {
    $where_conditions[] = "(d.tx_hash LIKE ? OR u.username LIKE ? OR d.address LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
}

if ($status_filter) {
    $where_conditions[] = "d.status = ?";
    $params[] = $status_filter;
}

if ($currency_filter) {
    $where_conditions[] = "d.currency = ?";
    $params[] = $currency_filter;
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total count
$count_sql = "
    SELECT COUNT(*) 
    FROM deposits d 
    LEFT JOIN users u ON d.user_id = u.id 
    $where_clause
";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_deposits = $stmt->fetchColumn() ?? 0;
$total_pages = ceil($total_deposits / $per_page);

// Get deposits
$sql = "
    SELECT d.*, u.username 
    FROM deposits d 
    LEFT JOIN users u ON d.user_id = u.id 
    $where_clause 
    ORDER BY d.created_at DESC 
    LIMIT $per_page OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$deposits = $stmt->fetchAll();

// Get statistics
$stats = [];
$stats['total'] = $pdo->query("SELECT COUNT(*) FROM deposits")->fetchColumn() ?? 0;
$stats['pending'] = $pdo->query("SELECT COUNT(*) FROM deposits WHERE status = 'pending'")->fetchColumn() ?? 0;
$stats['completed'] = $pdo->query("SELECT COUNT(*) FROM deposits WHERE status = 'completed'")->fetchColumn() ?? 0;
$stats['failed'] = $pdo->query("SELECT COUNT(*) FROM deposits WHERE status = 'failed'")->fetchColumn() ?? 0;
$stats['total_amount'] = $pdo->query("SELECT SUM(amount) FROM deposits WHERE status = 'completed'")->fetchColumn() ?? 0 ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposits Management - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    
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
            <a href="deposits.php" class="nav-link active">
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
            <a href="chat.php" class="nav-link">
                <i class="fas fa-comments"></i>Live Chat
            </a>
        </div>
        
        <!-- Logout Section -->
        <div class="logout-section">
            <a href="logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-arrow-down me-2"></i>Deposits Management
            </h1>
            <p class="text-muted">Process and manage user deposits</p>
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
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total']); ?></div>
                <div class="stat-label">Total Deposits</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['pending']); ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['completed']); ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['failed'] ?? 0); ?></div>
                <div class="stat-label">Failed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-info">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_amount'] ?? 0, 8); ?></div>
                <div class="stat-label">Total Amount (BTC)</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-card">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="TX Hash, Username, Address...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="failed" <?php echo $status_filter === 'failed' ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <select class="form-select" name="currency">
                        <option value="">All Currencies</option>
                        <option value="BTC" <?php echo $currency_filter === 'BTC' ? 'selected' : ''; ?>>Bitcoin</option>
                        <option value="ETH" <?php echo $currency_filter === 'ETH' ? 'selected' : ''; ?>>Ethereum</option>
                        <option value="USDT" <?php echo $currency_filter === 'USDT' ? 'selected' : ''; ?>>USDT</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Deposits Table -->
        <div class="deposits-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Currency</th>
                        <th>Address</th>
                        <th>TX Hash</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deposits)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-arrow-down text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">No deposits found</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deposits as $deposit): ?>
                            <tr>
                                <td>
                                    <small class="text-muted">#<?php echo $deposit['id']; ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($deposit['username'] ?? 'Unknown'); ?></div>
                                    <small class="text-muted">ID: <?php echo $deposit['user_id']; ?></small>
                                </td>
                                <td>
                                    <span class="amount-positive">
                                        +<?php echo number_format($deposit['amount'] ?? 0, 8); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="currency-badge">
                                        <?php echo $deposit['currency']; ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars(substr($deposit['address'], 0, 20) . '...'); ?>
                                    </small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo $deposit['tx_hash'] ? htmlspecialchars(substr($deposit['tx_hash'], 0, 20) . '...') : 'N/A'; ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $deposit['status']; ?>">
                                        <?php echo ucfirst($deposit['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?php echo date('M j, Y H:i', strtotime($deposit['created_at'])); ?></small>
                                </td>
                                <td>
                                    <?php if ($deposit['status'] === 'pending'): ?>
                                        <div class="d-flex gap-1">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="deposit_id" value="<?php echo $deposit['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Approve this deposit and credit user balance?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="deposit_id" value="<?php echo $deposit['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Reject this deposit?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav>
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&currency=<?php echo urlencode($currency_filter); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html> 