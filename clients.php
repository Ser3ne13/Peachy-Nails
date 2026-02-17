<?php
// admin/clients.php
// Enable error reporting at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session first
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in (direct check instead of requireLogin)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../admin.php');
    exit();
}

$db = getDB();
$message = '';
$messageType = '';

// Handle adding new client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    
    if (!empty($name) && !empty($phone)) {
        // Handle photo upload
        $photo_path = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadPhoto($_FILES['photo'], 'clients');
            if ($upload_result) {
                $photo_path = $upload_result;
            }
        }
        
        $query = "INSERT INTO clients (full_name, phone, email, address, notes, photo_path) 
                  VALUES (:name, :phone, :email, :address, :notes, :photo)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':notes', $notes);
        $stmt->bindParam(':photo', $photo_path);
        
        if ($stmt->execute()) {
            $message = 'Client added successfully!';
            $messageType = 'success';
            // Clear POST to prevent resubmission
            $_POST = array();
        } else {
            $message = 'Error adding client.';
            $messageType = 'error';
        }
    } else {
        $message = 'Name and phone are required.';
        $messageType = 'error';
    }
}

// Get all clients with their stats
$query = "SELECT c.*, 
          COUNT(DISTINCT a.appointment_id) as total_visits,
          COALESCE(SUM(t.total), 0) as total_spent,
          MAX(a.appointment_date) as last_visit
          FROM clients c
          LEFT JOIN appointments a ON c.client_id = a.client_id
          LEFT JOIN transactions t ON c.client_id = t.client_id AND t.status = 'completed'
          GROUP BY c.client_id
          ORDER BY c.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user info for display
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        /* Basic styles in case admin.css is missing */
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
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .admin-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #FF9AA2;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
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
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        .btn-primary {
            background: #FF9AA2;
            color: white;
        }
        .btn-primary:hover {
            background: #FFB7B2;
        }
        .client-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FF9AA2;
        }
        .client-photo-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFDAC9, #B5EAD7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FF9AA2;
            font-weight: bold;
            border: 2px solid #FF9AA2;
        }
        .client-name-link {
            color: #FF9AA2;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .client-name-link:hover {
            text-decoration: underline;
        }
        .photo-upload-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #FF9AA2;
            margin: 0 auto 1rem;
        }
        .photo-upload-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFDAC9, #B5EAD7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FF9AA2;
            font-size: 2rem;
            margin: 0 auto 1rem;
            border: 3px solid #FF9AA2;
        }
        .search-bar {
            margin-bottom: 1.5rem;
        }
        .search-box {
            width: 100%;
            max-width: 300px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo-area" style="padding: 20px; border-bottom: 1px solid #eee;">
                <div class="logo-icon" style="display: inline-block; margin-right: 10px;">
                    <i class="fas fa-spa" style="color: #FF9AA2; font-size: 24px;"></i>
                </div>
                <div class="logo-text" style="display: inline-block; font-weight: bold;">Peachy <span style="color: #FF9AA2;">POS</span></div>
            </div>
            
            <div class="nav-menu" style="padding: 20px 0;">
                <a href="dashboard.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none; transition: 0.3s;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-chart-bar"></i></div>
                    <div class="nav-text" style="display: inline-block;">Dashboard</div>
                </a>
                <a href="pos.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-cash-register"></i></div>
                    <div class="nav-text" style="display: inline-block;">Point of Sale</div>
                </a>
                <a href="appointments.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-calendar-check"></i></div>
                    <div class="nav-text" style="display: inline-block;">Appointments</div>
                </a>
                <a href="sales.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-chart-line"></i></div>
                    <div class="nav-text" style="display: inline-block;">Sales History</div>
                </a>
                <a href="inventory.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-boxes"></i></div>
                    <div class="nav-text" style="display: inline-block;">Inventory & Pricing</div>
                </a>
                <a href="employees.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-user-tie"></i></div>
                    <div class="nav-text" style="display: inline-block;">Employee Earnings</div>
                </a>
                <a href="clients.php" class="nav-item active" style="display: block; padding: 12px 20px; color: #FF9AA2; text-decoration: none; background: rgba(255,154,162,0.1); border-left: 3px solid #FF9AA2;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-users"></i></div>
                    <div class="nav-text" style="display: inline-block;">Clients</div>
                </a>
                <a href="settings.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-cog"></i></div>
                    <div class="nav-text" style="display: inline-block;">Settings</div>
                </a>
                <a href="../logout.php" class="nav-item" style="display: block; padding: 12px 20px; color: #555; text-decoration: none;">
                    <div class="nav-icon" style="display: inline-block; width: 30px;"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="nav-text" style="display: inline-block;">Logout</div>
                </a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1>Client Database</h1>
                    <p>View and manage client information</p>
                </div>
                
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle" style="cursor: pointer; font-size: 24px; display: none;">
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
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <!-- Add New Client Form -->
            <div class="add-client-form" style="background-color: white; border-radius: 15px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 1.5rem; color: #5a5a5a;">➕ Add New Client</h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                        <!-- Photo Upload Section -->
                        <div style="flex: 0 0 200px; text-align: center;">
                            <div id="photoPreview" class="photo-upload-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                            <input type="file" id="photoInput" name="photo" accept="image/*" style="display: none;">
                            <button type="button" class="btn btn-primary" onclick="document.getElementById('photoInput').click()" style="margin-top: 0.5rem; padding: 10px 20px;">
                                <i class="fas fa-camera"></i> Upload Photo
                            </button>
                            <p style="font-size: 0.8rem; color: #777; margin-top: 0.5rem;">Max file size: 2MB</p>
                        </div>
                        
                        <!-- Client Details Form -->
                        <div style="flex: 1; min-width: 300px;">
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div class="form-group">
                                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name *</label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Contact Number *</label>
                                    <input type="text" id="phone" name="phone" class="form-control" required placeholder="0917-123-4567">
                                </div>
                            </div>
                            
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div class="form-group">
                                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="client@email.com">
                                </div>
                                <div class="form-group">
                                    <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Address</label>
                                    <input type="text" id="address" name="address" class="form-control" placeholder="City, Philippines">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="notes" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Notes</label>
                                <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Preferences, concerns, social media..."></textarea>
                            </div>
                            
                            <button type="submit" name="add_client" class="btn btn-primary" style="padding: 12px 30px;">Add Client</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Search Bar -->
            <div class="search-bar">
                <input type="text" id="clientSearch" class="search-box" placeholder="Search clients by name or phone...">
            </div>

            <!-- Clients Table -->
            <div class="table-container">
                <h3 class="section-title" style="margin-bottom: 1.5rem;">Client Database</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Last Visit</th>
                            <th>Total Spent</th>
                            <th>Visits</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody id="clientsTableBody">
                        <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #777; padding: 2rem;">
                                No clients found. Add your first client above!
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($clients as $client): 
                                $initials = '';
                                $name_parts = explode(' ', $client['full_name']);
                                foreach ($name_parts as $part) {
                                    if (!empty($part)) $initials .= strtoupper(substr($part, 0, 1));
                                }
                            ?>
                            <tr class="client-row">
                                <td>
                                    <div class="client-name-link">
                                        <?php if (!empty($client['photo_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($client['photo_path']); ?>" class="client-photo" alt="<?php echo htmlspecialchars($client['full_name']); ?>">
                                        <?php else: ?>
                                            <div class="client-photo-placeholder"><?php echo $initials ?: '?'; ?></div>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($client['full_name']); ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                                <td><?php echo htmlspecialchars($client['email'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($client['address'] ?: '-'); ?></td>
                                <td><?php echo $client['last_visit'] ? date('M d, Y', strtotime($client['last_visit'])) : 'No visits'; ?></td>
                                <td>₱<?php echo number_format($client['total_spent'] ?? 0); ?></td>
                                <td><?php echo $client['total_visits'] ?? 0; ?></td>
                                <td style="max-width: 200px; font-size: 0.9rem;"><?php echo htmlspecialchars(substr($client['notes'] ?? '', 0, 50)) . (strlen($client['notes'] ?? '') > 50 ? '...' : ''); ?></td>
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
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
        }

        // Photo preview
        const photoInput = document.getElementById('photoInput');
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Check file size (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File is too large. Maximum size is 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const preview = document.getElementById('photoPreview');
                        preview.innerHTML = `<img src="${event.target.result}" class="photo-upload-preview">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Client search
        const clientSearch = document.getElementById('clientSearch');
        if (clientSearch) {
            clientSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#clientsTableBody tr');
                
                rows.forEach(row => {
                    if (row.cells.length > 0) { // Skip the "No clients" row
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        }

        // Auto-hide alert after 3 seconds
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