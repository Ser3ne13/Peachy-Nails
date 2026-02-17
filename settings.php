<?php
// admin/settings.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
$message = '';
$messageType = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $settings = [
        'studio_name' => sanitize($_POST['studio_name'] ?? ''),
        'contact_number' => sanitize($_POST['contact_number'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'business_hours' => sanitize($_POST['business_hours'] ?? ''),
        'commission_rate' => floatval($_POST['commission_rate'] ?? 15),
        'address' => sanitize($_POST['address'] ?? ''),
        'instagram' => sanitize($_POST['instagram'] ?? ''),
        'facebook' => sanitize($_POST['facebook'] ?? ''),
        'viber' => sanitize($_POST['viber'] ?? '')
    ];
    
    $success = true;
    
    foreach ($settings as $key => $value) {
        // Check if setting exists
        $check_query = "SELECT COUNT(*) as count FROM settings WHERE setting_key = :key";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':key', $key);
        $check_stmt->execute();
        $exists = $check_stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
        
        if ($exists) {
            $query = "UPDATE settings SET setting_value = :value WHERE setting_key = :key";
        } else {
            $query = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)";
        }
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':key', $key);
        $stmt->bindParam(':value', $value);
        
        if (!$stmt->execute()) {
            $success = false;
        }
    }
    
    if ($success) {
        $message = 'Settings updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating settings.';
        $messageType = 'error';
    }
}

// Get current settings
$settings = [];
$query = "SELECT setting_key, setting_value FROM settings";
$stmt = $db->prepare($query);
$stmt->execute();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Default values if not set
$studio_name = $settings['studio_name'] ?? 'Peachy Nails Studio';
$contact_number = $settings['contact_number'] ?? '0917-123-4567';
$email = $settings['email'] ?? 'hello@peachynails.com';
$business_hours = $settings['business_hours'] ?? "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$commission_rate = $settings['commission_rate'] ?? '15';
$address = $settings['address'] ?? 'Near SM North EDSA, Quezon City';
$instagram = $settings['instagram'] ?? '@peachynails';
$facebook = $settings['facebook'] ?? 'Peachy Nails Studio';
$viber = $settings['viber'] ?? '0917-123-4567';

// Get user info
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .settings-form {
            max-width: 800px;
            margin: 0 auto;
        }
        .settings-group {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 10px;
        }
        .settings-group h4 {
            margin-bottom: 1.5rem;
            color: #5a5a5a;
            border-bottom: 2px solid #FF9AA2;
            padding-bottom: 0.5rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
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
                <a href="settings.php" class="nav-item active">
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
                    <h1>Studio Settings</h1>
                    <p>Update studio information and preferences</p>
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
            <div class="alert alert-<?php echo $messageType; ?>" style="padding: 1rem; background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <div class="table-container">
                <form method="POST" class="settings-form">
                    <!-- Studio Information -->
                    <div class="settings-group">
                        <h4>🏢 Studio Information</h4>
                        
                        <div class="form-group">
                            <label for="studio_name">Studio Name</label>
                            <input type="text" id="studio_name" name="studio_name" class="form-control" value="<?php echo htmlspecialchars($studio_name); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Studio Address</label>
                            <input type="text" id="address" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_number">Contact Number</label>
                                <input type="text" id="contact_number" name="contact_number" class="form-control" value="<?php echo htmlspecialchars($contact_number); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Business Hours -->
                    <div class="settings-group">
                        <h4>⏰ Business Hours</h4>
                        
                        <div class="form-group">
                            <label for="business_hours">Hours (one per line)</label>
                            <textarea id="business_hours" name="business_hours" class="form-control" rows="4" required><?php echo htmlspecialchars($business_hours); ?></textarea>
                            <small style="color: #777;">Format: Monday–Friday: 10:00 AM – 7:00 PM (one per line)</small>
                        </div>
                    </div>

                    <!-- Commission Settings -->
                    <div class="settings-group">
                        <h4>💰 Commission Settings</h4>
                        
                        <div class="form-group">
                            <label for="commission_rate">Default Cashier Commission Rate (%)</label>
                            <input type="number" id="commission_rate" name="commission_rate" class="form-control" value="<?php echo htmlspecialchars($commission_rate); ?>" min="0" max="50" step="0.5" required>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="settings-group">
                        <h4>📱 Social Media Links</h4>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="instagram">Instagram</label>
                                <input type="text" id="instagram" name="instagram" class="form-control" value="<?php echo htmlspecialchars($instagram); ?>" placeholder="@username">
                            </div>
                            
                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <input type="text" id="facebook" name="facebook" class="form-control" value="<?php echo htmlspecialchars($facebook); ?>" placeholder="Page name">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="viber">Viber Number</label>
                            <input type="text" id="viber" name="viber" class="form-control" value="<?php echo htmlspecialchars($viber); ?>" placeholder="0917-123-4567">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" name="update_settings" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">
                            <i class="fas fa-save"></i> Save All Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Database Info -->
            <div class="table-container" style="margin-top: 2rem; background-color: #f9f9f9;">
                <h4 style="margin-bottom: 1rem; color: #5a5a5a;">📊 Database Information</h4>
                <table style="width: auto;">
                    <tr>
                        <td><strong>Database Name:</strong></td>
                        <td>peachy_nails_db</td>
                    </tr>
                    <tr>
                        <td><strong>Total Tables:</strong></td>
                        <td>7 (services, clients, employees, appointments, transactions, transaction_items, settings)</td>
                    </tr>
                    <tr>
                        <td><strong>Last Updated:</strong></td>
                        <td><?php echo date('F j, Y h:i A'); ?></td>
                    </tr>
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