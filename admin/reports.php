<?php
/**
 * Reports Page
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

// Get date range
$date_from = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$date_to = $_GET['date_to'] ?? date('Y-m-d');

// Get statistics
$stats = [];

// User statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['new_users'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE DATE(last_login) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['active_users'] = $stmt->fetchColumn();

// Financial statistics
$stmt = $pdo->prepare("SELECT SUM(amount) FROM deposits WHERE status = 'completed' AND DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['total_deposits'] = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT SUM(amount) FROM withdrawals WHERE status IN ('approved', 'completed') AND DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['total_withdrawals'] = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT SUM(bet_amount) FROM bets WHERE DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['total_wagered'] = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT SUM(win_amount) FROM bets WHERE result = 'win' AND DATE(created_at) BETWEEN ? AND ?");
$stmt->execute([$date_from, $date_to]);
$stats['total_won'] = $stmt->fetchColumn() ?? 0;

// Calculate profit
$stats['profit'] = $stats['total_wagered'] - $stats['total_won'];

// Get daily data for charts
$daily_data = [];
$stmt = $pdo->prepare("
    SELECT DATE(created_at) as date, 
           COUNT(*) as users,
           SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END) as deposits,
           SUM(CASE WHEN type = 'withdrawal' THEN amount ELSE 0 END) as withdrawals
    FROM (
        SELECT created_at, 'user' as type, 0 as amount FROM users WHERE DATE(created_at) BETWEEN ? AND ?
        UNION ALL
        SELECT created_at, type, amount FROM deposits WHERE status = 'completed' AND DATE(created_at) BETWEEN ? AND ?
        UNION ALL
        SELECT created_at, type, amount FROM withdrawals WHERE status IN ('approved', 'completed') AND DATE(created_at) BETWEEN ? AND ?
    ) combined
    GROUP BY DATE(created_at)
    ORDER BY date
");
$stmt->execute([$date_from, $date_to, $date_from, $date_to, $date_from, $date_to]);
$daily_data = $stmt->fetchAll();

// Prepare chart data
$chart_labels = [];
$chart_users = [];
$chart_deposits = [];
$chart_withdrawals = [];

foreach ($daily_data as $data) {
    $chart_labels[] = date('M j', strtotime($data['date']));
    $chart_users[] = $data['users'];
    $chart_deposits[] = $data['deposits'];
    $chart_withdrawals[] = $data['withdrawals'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border-left: 4px solid #ffd700;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .chart-card {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .chart-title {
            color: #333;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .filters-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: none;
            color: #000;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
            color: #000;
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
            <a href="reports.php" class="nav-link active">
                <i class="fas fa-chart-bar"></i>Reports
            </a>
            <a href="chat.php" class="nav-link">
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
                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics
            </h1>
            <p class="text-muted">Comprehensive casino performance reports and insights</p>
        </div>

        <!-- Date Filters -->
        <div class="filters-card">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Apply Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon text-primary">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['new_users']); ?></div>
                <div class="stat-label">New Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['active_users']); ?></div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-info">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_deposits'], 8); ?></div>
                <div class="stat-label">Total Deposits (BTC)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_withdrawals'], 8); ?></div>
                <div class="stat-label">Total Withdrawals (BTC)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-secondary">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_wagered'], 8); ?></div>
                <div class="stat-label">Total Wagered (BTC)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-danger">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_won'], 8); ?></div>
                <div class="stat-label">Total Won (BTC)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-value"><?php echo number_format($stats['profit'], 8); ?></div>
                <div class="stat-label">Profit (BTC)</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-8">
                <div class="chart-card">
                    <h5 class="chart-title">Daily Activity Overview</h5>
                    <canvas id="activityChart" height="100"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chart-card">
                    <h5 class="chart-title">Financial Overview</h5>
                    <canvas id="financialChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="chart-card">
                    <h5 class="chart-title">User Growth</h5>
                    <canvas id="userChart" height="100"></canvas>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-card">
                    <h5 class="chart-title">Revenue vs Payouts</h5>
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activity Chart
        const activityCtx = document.getElementById('activityChart').getContext('2d');
        new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'New Users',
                    data: <?php echo json_encode($chart_users); ?>,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Deposits (BTC)',
                    data: <?php echo json_encode($chart_deposits); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Withdrawals (BTC)',
                    data: <?php echo json_encode($chart_withdrawals); ?>,
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Financial Chart
        const financialCtx = document.getElementById('financialChart').getContext('2d');
        new Chart(financialCtx, {
            type: 'doughnut',
            data: {
                labels: ['Deposits', 'Withdrawals', 'Wagered', 'Won'],
                datasets: [{
                    data: [
                        <?php echo $stats['total_deposits']; ?>,
                        <?php echo $stats['total_withdrawals']; ?>,
                        <?php echo $stats['total_wagered']; ?>,
                        <?php echo $stats['total_won']; ?>
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#6c757d',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // User Chart
        const userCtx = document.getElementById('userChart').getContext('2d');
        new Chart(userCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'New Users',
                    data: <?php echo json_encode($chart_users); ?>,
                    backgroundColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Revenue', 'Payouts'],
                datasets: [{
                    label: 'BTC',
                    data: [
                        <?php echo $stats['total_deposits']; ?>,
                        <?php echo $stats['total_withdrawals']; ?>
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html> 