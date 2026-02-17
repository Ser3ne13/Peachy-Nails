<?php
// admin/dashboard.php
// Enable error reporting at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session first
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin.php');
    exit();
}

$db = getDB();

// Get today's date
$today = date('Y-m-d');

// Get today's sales
$today_sales_query = "SELECT COALESCE(SUM(total), 0) as total FROM transactions WHERE DATE(transaction_date) = :today AND status = 'completed'";
$today_sales_stmt = $db->prepare($today_sales_query);
$today_sales_stmt->bindParam(':today', $today);
$today_sales_stmt->execute();
$today_sales = $today_sales_stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get today's transactions count
$today_transactions_query = "SELECT COUNT(*) as count FROM transactions WHERE DATE(transaction_date) = :today AND status = 'completed'";
$today_transactions_stmt = $db->prepare($today_transactions_query);
$today_transactions_stmt->bindParam(':today', $today);
$today_transactions_stmt->execute();
$today_transactions = $today_transactions_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get total clients
$total_clients_query = "SELECT COUNT(*) as count FROM clients";
$total_clients_stmt = $db->prepare($total_clients_query);
$total_clients_stmt->execute();
$total_clients = $total_clients_stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get monthly revenue (current month)
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');
$monthly_revenue_query = "SELECT COALESCE(SUM(total), 0) as total FROM transactions WHERE DATE(transaction_date) BETWEEN :start AND :end AND status = 'completed'";
$monthly_revenue_stmt = $db->prepare($monthly_revenue_query);
$monthly_revenue_stmt->bindParam(':start', $month_start);
$monthly_revenue_stmt->bindParam(':end', $month_end);
$monthly_revenue_stmt->execute();
$monthly_revenue = $monthly_revenue_stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get monthly profit
$monthly_profit_query = "SELECT COALESCE(SUM(profit), 0) as total FROM transactions WHERE DATE(transaction_date) BETWEEN :start AND :end AND status = 'completed'";
$monthly_profit_stmt = $db->prepare($monthly_profit_query);
$monthly_profit_stmt->bindParam(':start', $month_start);
$monthly_profit_stmt->bindParam(':end', $month_end);
$monthly_profit_stmt->execute();
$monthly_profit = $monthly_profit_stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get total sales all time
$total_sales_query = "SELECT COALESCE(SUM(total), 0) as total FROM transactions WHERE status = 'completed'";
$total_sales_stmt = $db->prepare($total_sales_query);
$total_sales_stmt->execute();
$total_sales = $total_sales_stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get today's transactions
$today_transactions_list_query = "SELECT t.*, c.full_name as client_name 
                                  FROM transactions t 
                                  LEFT JOIN clients c ON t.client_id = c.client_id 
                                  WHERE DATE(t.transaction_date) = :today AND t.status = 'completed'
                                  ORDER BY t.transaction_date DESC";
$today_transactions_list_stmt = $db->prepare($today_transactions_list_query);
$today_transactions_list_stmt->bindParam(':today', $today);
$today_transactions_list_stmt->execute();
$today_transactions_list = $today_transactions_list_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user name with fallback
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        /* Add this to ensure visibility if admin.css is missing */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <div class="logo-text">Peachy <span>POS</span></div>
            </div>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item active">
                    <div class="nav-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="nav-text">Dashboard</div>
                </a>
                <a href="pos.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="nav-text">Point of Sale</div>
                </a>
                <a href="appointments.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="nav-text">Appointments</div>
                </a>
                <a href="sales.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="nav-text">Sales History</div>
                </a>
                <a href="inventory.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-boxes"></i></div>
                    <div class="nav-text">Inventory & Pricing</div>
                </a>
                <a href="employees.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="nav-text">Employee Earnings</div>
                </a>
                <a href="clients.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-users"></i></div>
                    <div class="nav-text">Clients</div>
                </a>
                <a href="settings.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-cog"></i></div>
                    <div class="nav-text">Settings</div>
                </a>
                <a href="logout.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="nav-text">Logout</div>
                </a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1>Dashboard Overview</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>! Here's your business overview.</p>
                </div>
                
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="current-date" id="current-date">
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                    <div class="admin-profile">
                        <div class="admin-avatar"><?php echo htmlspecialchars($user_initial); ?></div>
                        <div class="admin-name"><?php echo htmlspecialchars($user_name); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Summary Cards -->
            <div class="cards-grid">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($today_sales); ?></div>
                            <div class="card-title">Today's Sales</div>
                        </div>
                        <div class="card-icon sales">
                            <i class="fas fa-peso-sign"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number"><?php echo $today_transactions; ?></div>
                            <div class="card-title">Today's Transactions</div>
                        </div>
                        <div class="card-icon appointments">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number"><?php echo $total_clients; ?></div>
                            <div class="card-title">Total Clients</div>
                        </div>
                        <div class="card-icon clients">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($monthly_revenue); ?></div>
                            <div class="card-title">Monthly Revenue</div>
                        </div>
                        <div class="card-icon revenue">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($monthly_profit); ?></div>
                            <div class="card-title">Monthly Profit</div>
                        </div>
                        <div class="card-icon profit">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($total_sales); ?></div>
                            <div class="card-title">Total Sales (All Time)</div>
                        </div>
                        <div class="card-icon revenue">
                            <i class="fas fa-trophy"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Today's Transactions -->
            <div class="table-container">
                <h3 class="section-title">Today's Transactions</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Transaction ID</th>
                            <th>Client</th>
                            <th>Cashier</th>
                            <th>Amount</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($today_transactions_list)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #777; padding: 2rem;">
                                No transactions today.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($today_transactions_list as $transaction): ?>
                            <tr>
                                <td><?php echo date('h:i A', strtotime($transaction['transaction_date'])); ?></td>
                                <td><?php echo htmlspecialchars($transaction['transaction_code']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['client_name'] ?? 'Walk-in Customer'); ?></td>
                                <td>Mina</td>
                                <td>₱<?php echo number_format($transaction['total']); ?></td>
                                <td><span class="status-badge status-completed"><?php echo htmlspecialchars($transaction['payment_method']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>
</body>
</html>