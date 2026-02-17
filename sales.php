<?php
// admin/sales.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin.php');
    exit();
}

$db = getDB();
$message = '';
$messageType = '';

// Handle void/refund
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $transaction_id = intval($_POST['transaction_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    
    if ($transaction_id > 0 && in_array($action, ['void', 'refund'])) {
        $status = $action === 'void' ? 'voided' : 'refunded';
        $query = "UPDATE transactions SET status = :status WHERE transaction_id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $transaction_id);
        
        if ($stmt->execute()) {
            $message = 'Transaction ' . $action . 'ed successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error updating transaction.';
            $messageType = 'error';
        }
    }
}

// Get date range from request or default to last 30 days
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Get sales data
$query = "SELECT t.*, c.full_name as client_name, e.full_name as employee_name 
          FROM transactions t
          LEFT JOIN clients c ON t.client_id = c.client_id
          LEFT JOIN employees e ON t.employee_id = e.employee_id
          WHERE DATE(t.transaction_date) BETWEEN :start AND :end
          ORDER BY t.transaction_date DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(':start', $start_date);
$stmt->bindParam(':end', $end_date);
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$total_sales = 0;
$total_cost = 0;
$total_profit = 0;
$total_transactions = count($transactions);

foreach ($transactions as $t) {
    if ($t['status'] === 'completed') {
        $total_sales += $t['total'];
        $total_cost += $t['cost_total'];
        $total_profit += $t['profit'];
    }
}

// Get daily sales for chart
$daily_query = "SELECT DATE(transaction_date) as date, 
                SUM(CASE WHEN status = 'completed' THEN total ELSE 0 END) as sales,
                SUM(CASE WHEN status = 'completed' THEN profit ELSE 0 END) as profit
                FROM transactions
                WHERE DATE(transaction_date) BETWEEN :start AND :end
                GROUP BY DATE(transaction_date)
                ORDER BY date";

$daily_stmt = $db->prepare($daily_query);
$daily_stmt->bindParam(':start', $start_date);
$daily_stmt->bindParam(':end', $end_date);
$daily_stmt->execute();
$daily_data = $daily_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get payment method breakdown
$payment_query = "SELECT payment_method, 
                  COUNT(*) as count,
                  SUM(total) as total
                  FROM transactions
                  WHERE DATE(transaction_date) BETWEEN :start AND :end
                  AND status = 'completed'
                  GROUP BY payment_method";
$payment_stmt = $db->prepare($payment_query);
$payment_stmt->bindParam(':start', $start_date);
$payment_stmt->bindParam(':end', $end_date);
$payment_stmt->execute();
$payment_data = $payment_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user info
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales History - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .filter-form {
            display: flex;
            gap: 1rem;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #FF9AA2;
            margin: 0.5rem 0;
        }
        .stat-label {
            color: var(--light-text);
            font-size: 0.9rem;
        }
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .status-completed { background: #d4edda; color: #155724; }
        .status-voided { background: #f8d7da; color: #721c24; text-decoration: line-through; }
        .status-refunded { background: #fff3cd; color: #856404; }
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
                <a href="dashboard.php" class="nav-item">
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
                <a href="sales.php" class="nav-item active">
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
                <a href="../logout.php" class="nav-item">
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
                    <h1>Sales History</h1>
                    <p>View and analyze your sales data</p>
                </div>
                
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="current-date">
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                    <div class="admin-profile">
                        <div class="admin-avatar"><?php echo htmlspecialchars($user_initial); ?></div>
                        <div class="admin-name"><?php echo htmlspecialchars($user_name); ?></div>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Date Filter -->
            <div class="filter-section">
                <h3 style="margin-bottom: 1rem;">📅 Date Range</h3>
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="start_date">From:</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="filter-group">
                        <label for="end_date">To:</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn btn-primary">Apply Filter</button>
                        <a href="sales.php" class="btn btn-secondary" style="margin-left: 0.5rem;">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Summary Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Transactions</div>
                    <div class="stat-value"><?php echo $total_transactions; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Sales</div>
                    <div class="stat-value">₱<?php echo number_format($total_sales); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Cost</div>
                    <div class="stat-value">₱<?php echo number_format($total_cost); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Profit</div>
                    <div class="stat-value">₱<?php echo number_format($total_profit); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Profit Margin</div>
                    <div class="stat-value">
                        <?php 
                        $margin = $total_sales > 0 ? round(($total_profit / $total_sales) * 100, 1) : 0;
                        echo $margin . '%';
                        ?>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Average Transaction</div>
                    <div class="stat-value">
                        ₱<?php echo $total_transactions > 0 ? number_format($total_sales / $total_transactions) : 0; ?>
                    </div>
                </div>
            </div>

            <!-- Sales Chart -->
            <div class="chart-container">
                <h3 style="margin-bottom: 1rem;">📈 Daily Sales Trend</h3>
                <canvas id="salesChart" style="height: 300px;"></canvas>
            </div>

            <!-- Payment Methods Breakdown -->
            <div class="stats-grid">
                <?php foreach ($payment_data as $payment): ?>
                <div class="stat-card">
                    <div class="stat-label"><?php echo ucfirst($payment['payment_method']); ?></div>
                    <div class="stat-value">₱<?php echo number_format($payment['total']); ?></div>
                    <div style="font-size: 0.9rem;"><?php echo $payment['count']; ?> transactions</div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Transactions Table -->
            <div class="table-container">
                <h3 class="section-title">Transaction History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Transaction ID</th>
                            <th>Reference</th>
                            <th>Client</th>
                            <th>Cashier</th>
                            <th>Total</th>
                            <th>Cost</th>
                            <th>Profit</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="11" style="text-align: center; color: #777; padding: 2rem;">
                                No transactions found for this period.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?php echo date('M d, Y h:i A', strtotime($t['transaction_date'])); ?></td>
                                <td><?php echo htmlspecialchars($t['transaction_code']); ?></td>
                                <td><?php echo htmlspecialchars($t['reference_number'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($t['client_name'] ?? 'Walk-in'); ?></td>
                                <td><?php echo htmlspecialchars($t['employee_name'] ?? 'N/A'); ?></td>
                                <td>₱<?php echo number_format($t['total']); ?></td>
                                <td>₱<?php echo number_format($t['cost_total']); ?></td>
                                <td>₱<?php echo number_format($t['profit']); ?></td>
                                <td><?php echo ucfirst($t['payment_method']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $t['status']; ?>">
                                        <?php echo ucfirst($t['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($t['status'] === 'completed'): ?>
                                    <div class="action-buttons">
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Void this transaction?');">
                                            <input type="hidden" name="transaction_id" value="<?php echo $t['transaction_id']; ?>">
                                            <input type="hidden" name="action" value="void">
                                            <button type="submit" class="btn btn-sm btn-warning">Void</button>
                                        </form>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Refund this transaction?');">
                                            <input type="hidden" name="transaction_id" value="<?php echo $t['transaction_id']; ?>">
                                            <input type="hidden" name="action" value="refund">
                                            <button type="submit" class="btn btn-sm btn-info">Refund</button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Export Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button class="btn btn-primary" onclick="exportToCSV()">
                    <i class="fas fa-file-csv"></i> Export to CSV
                </button>
                <button class="btn btn-success" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </button>
            </div>
        </main>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });

        // Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($daily_data, 'date')); ?>,
                datasets: [{
                    label: 'Sales (₱)',
                    data: <?php echo json_encode(array_column($daily_data, 'sales')); ?>,
                    borderColor: '#FF9AA2',
                    backgroundColor: 'rgba(255, 154, 162, 0.1)',
                    tension: 0.1
                }, {
                    label: 'Profit (₱)',
                    data: <?php echo json_encode(array_column($daily_data, 'profit')); ?>,
                    borderColor: '#B5EAD7',
                    backgroundColor: 'rgba(181, 234, 215, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Export to CSV
        function exportToCSV() {
            const transactions = <?php echo json_encode($transactions); ?>;
            let csv = 'Date,Transaction ID,Reference,Client,Cashier,Total,Cost,Profit,Payment,Status\n';
            
            transactions.forEach(t => {
                csv += `"${t.transaction_date}","${t.transaction_code}","${t.reference_number || ''}","${t.client_name || 'Walk-in'}","${t.employee_name || ''}",${t.total},${t.cost_total},${t.profit},${t.payment_method},${t.status}\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'sales_report.csv';
            a.click();
        }

        // Auto-hide alert
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            }, 3000);
        }
    </script>
</body>
</html>