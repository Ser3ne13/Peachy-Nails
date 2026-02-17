<?php
// At the very top - NO EMPTY LINES BEFORE THIS
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session immediately
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database and functions
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in (call this ONLY once)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin.php');
    exit();
}

// Get database connection
$db = getDB();
$message = '';
$messageType = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $appointment_id = intval($_POST['appointment_id'] ?? 0);
    
    if ($_POST['action'] === 'confirm') {
        $query = "UPDATE appointments SET status = 'confirmed' WHERE appointment_id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $appointment_id);
        if ($stmt->execute()) {
            $message = 'Appointment confirmed successfully!';
            $messageType = 'success';
        }
    } elseif ($_POST['action'] === 'cancel') {
        $query = "UPDATE appointments SET status = 'cancelled' WHERE appointment_id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $appointment_id);
        if ($stmt->execute()) {
            $message = 'Appointment cancelled.';
            $messageType = 'warning';
        }
    } elseif ($_POST['action'] === 'complete') {
        $query = "UPDATE appointments SET status = 'completed' WHERE appointment_id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $appointment_id);
        if ($stmt->execute()) {
            $message = 'Appointment marked as completed!';
            $messageType = 'success';
        }
    }
}

// Get all appointments with client and service info
$query = "SELECT a.*, s.service_name, s.price, c.full_name as client_full_name 
          FROM appointments a
          LEFT JOIN services s ON a.service_id = s.service_id
          LEFT JOIN clients c ON a.client_id = c.client_id
          ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate pending and confirmed appointments
$pending_appointments = array_filter($appointments, function($app) {
    return $app['status'] === 'pending';
});

$confirmed_appointments = array_filter($appointments, function($app) {
    return $app['status'] === 'confirmed' || $app['status'] === 'completed';
});

$other_appointments = array_filter($appointments, function($app) {
    return $app['status'] === 'cancelled';
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 1rem;
        }
        .filter-tab {
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        .filter-tab:hover {
            background-color: rgba(255, 154, 162, 0.1);
        }
        .filter-tab.active {
            background: linear-gradient(to right, #FF9AA2, #FFB7B2);
            color: white;
        }
        .appointment-section {
            margin-bottom: 2.5rem;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .section-header h3 {
            color: #5a5a5a;
            font-size: 1.2rem;
        }
        .badge-count {
            background-color: #FF9AA2;
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
        }
        /* Add this to ensure visibility */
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
                <a href="appointments.php" class="nav-item active">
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
                    <h1>Appointment Management</h1>
                    <p>Manage booking requests and appointments</p>
                </div>
                
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="current-date">
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                    <div class="admin-profile">
                        <div class="admin-avatar"><?php echo substr($_SESSION['user_name'] ?? 'U', 0, 1); ?></div>
                        <div class="admin-name"><?php echo $_SESSION['user_name'] ?? 'User'; ?></div>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>" style="padding: 1rem; background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#fff3cd'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#856404'; ?>; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <!-- Pending Appointments Section -->
            <div class="appointment-section">
                <div class="section-header">
                    <h3>📌 Pending Appointments <span class="badge-count"><?php echo count($pending_appointments); ?></span></h3>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Client Name</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Service</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pending_appointments)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: #777; padding: 2rem;">
                                    No pending appointments.
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($pending_appointments as $app): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($app['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($app['client_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['client_phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['client_email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['service_name'] ?? 'N/A'); ?><br><small>₱<?php echo number_format($app['price'] ?? 0); ?></small></td>
                                    <td><?php echo htmlspecialchars(substr($app['notes'] ?? '', 0, 30)) . (strlen($app['notes'] ?? '') > 30 ? '...' : ''); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="appointment_id" value="<?php echo $app['appointment_id']; ?>">
                                                <input type="hidden" name="action" value="confirm">
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirm this appointment?')">✓ Confirm</button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="appointment_id" value="<?php echo $app['appointment_id']; ?>">
                                                <input type="hidden" name="action" value="cancel">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">✗ Cancel</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Confirmed/Completed Appointments Section -->
            <div class="appointment-section">
                <div class="section-header">
                    <h3>✅ Confirmed & Completed <span class="badge-count"><?php echo count($confirmed_appointments); ?></span></h3>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Client Name</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($confirmed_appointments)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #777; padding: 2rem;">
                                    No confirmed appointments.
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($confirmed_appointments as $app): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($app['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($app['client_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['service_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($app['status'] === 'confirmed'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="appointment_id" value="<?php echo $app['appointment_id']; ?>">
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark as completed?')">✓ Complete</button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cancelled Appointments -->
            <?php if (!empty($other_appointments)): ?>
            <div class="appointment-section">
                <div class="section-header">
                    <h3>❌ Cancelled Appointments</h3>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($other_appointments as $app): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($app['appointment_date'])); ?></td>
                                <td><?php echo htmlspecialchars($app['client_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($app['service_name'] ?? 'N/A'); ?></td>
                                <td><span class="status-badge status-cancelled">Cancelled</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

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