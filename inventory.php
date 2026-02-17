<?php
// admin/inventory.php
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

// Handle add/edit/delete service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $cost = floatval($_POST['cost'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $category = sanitize($_POST['category'] ?? 'manicure');
        
        if (!empty($name) && $price > 0) {
            $query = "INSERT INTO services (service_name, description, price, cost, stock, category) 
                      VALUES (:name, :description, :price, :cost, :stock, :category)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':cost', $cost);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':category', $category);
            
            if ($stmt->execute()) {
                $message = 'Service added successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error adding service.';
                $messageType = 'error';
            }
        } else {
            $message = 'Name and price are required.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_service'])) {
        $id = intval($_POST['service_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $cost = floatval($_POST['cost'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $category = sanitize($_POST['category'] ?? 'manicure');
        
        if ($id > 0 && !empty($name)) {
            $query = "UPDATE services SET service_name = :name, description = :description, price = :price, cost = :cost, stock = :stock, category = :category WHERE service_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':cost', $cost);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $message = 'Service updated successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error updating service.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['delete_service'])) {
        $id = intval($_POST['service_id'] ?? 0);
        
        if ($id > 0) {
            $query = "DELETE FROM services WHERE service_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $message = 'Service deleted successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error deleting service.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['update_stock'])) {
        $id = intval($_POST['service_id'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        
        if ($id > 0) {
            $query = "UPDATE services SET stock = :stock WHERE service_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $message = 'Stock updated successfully!';
                $messageType = 'success';
            }
        }
    }
}

// Get all services
$query = "SELECT * FROM services ORDER BY category, service_name";
$stmt = $db->prepare($query);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$total_services = count($services);
$total_inventory_value = 0;
$total_potential_revenue = 0;
foreach ($services as $s) {
    $total_inventory_value += ($s['cost'] * $s['stock']);
    $total_potential_revenue += ($s['price'] * $s['stock']);
}

// Get user info
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .service-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .service-card:hover {
            transform: translateY(-5px);
        }
        .stock-low {
            color: #dc3545;
            font-weight: 600;
        }
        .stock-medium {
            color: #ffc107;
            font-weight: 600;
        }
        .stock-high {
            color: #28a745;
            font-weight: 600;
        }
        .profit-positive {
            color: #28a745;
            font-weight: 600;
        }
        .profit-negative {
            color: #dc3545;
            font-weight: 600;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .close {
            float: right;
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: #FF9AA2;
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
                <a href="inventory.php" class="nav-item active">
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
                    <h1>Inventory & Pricing</h1>
                    <p>Manage services, costs, and stock levels</p>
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
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>" style="padding: 1rem; background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <!-- Summary Cards -->
            <div class="cards-grid">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number"><?php echo $total_services; ?></div>
                            <div class="card-title">Total Services</div>
                        </div>
                        <div class="card-icon appointments">
                            <i class="fas fa-cut"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($total_inventory_value); ?></div>
                            <div class="card-title">Inventory Value (Cost)</div>
                        </div>
                        <div class="card-icon sales">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($total_potential_revenue); ?></div>
                            <div class="card-title">Potential Revenue</div>
                        </div>
                        <div class="card-icon revenue">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">₱<?php echo number_format($total_potential_revenue - $total_inventory_value); ?></div>
                            <div class="card-title">Potential Profit</div>
                        </div>
                        <div class="card-icon profit">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Service
                </button>
                <button class="btn btn-info" onclick="window.location.href='inventory.php?export=1'">
                    <i class="fas fa-download"></i> Export Inventory
                </button>
            </div>

            <!-- Services Grid -->
            <div class="services-grid-admin">
                <?php foreach ($services as $service): 
                    $profit = $service['price'] - $service['cost'];
                    $profit_margin = $service['price'] > 0 ? round(($profit / $service['price']) * 100, 1) : 0;
                    
                    $stock_class = 'stock-high';
                    if ($service['stock'] <= 5) $stock_class = 'stock-low';
                    elseif ($service['stock'] <= 15) $stock_class = 'stock-medium';
                    
                    $profit_class = $profit > 0 ? 'profit-positive' : 'profit-negative';
                ?>
                <div class="service-card-admin">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <h3 style="margin-bottom: 0.3rem;"><?php echo htmlspecialchars($service['service_name']); ?></h3>
                            <span class="status-badge" style="background: rgba(255,154,162,0.1); color: #FF9AA2;">
                                <?php echo ucfirst($service['category'] ?? 'General'); ?>
                            </span>
                        </div>
                        <span class="stock-count <?php echo $stock_class; ?>">
                            Stock: <?php echo $service['stock']; ?>
                        </span>
                    </div>
                    
                    <p style="color: var(--light-text); font-size: 0.9rem; margin-bottom: 1rem;">
                        <?php echo htmlspecialchars($service['description'] ?: 'No description'); ?>
                    </p>
                    
                    <div class="service-cost-profit">
                        <div class="cost-item">
                            <div class="cost-label">Cost</div>
                            <div class="cost-value cost">₱<?php echo number_format($service['cost']); ?></div>
                        </div>
                        <div class="cost-item">
                            <div class="cost-label">Price</div>
                            <div class="cost-value price">₱<?php echo number_format($service['price']); ?></div>
                        </div>
                        <div class="cost-item">
                            <div class="cost-label">Profit</div>
                            <div class="cost-value <?php echo $profit_class; ?>">₱<?php echo number_format($profit); ?></div>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin: 1rem 0; color: var(--info); font-weight: 500;">
                        Margin: <?php echo $profit_margin; ?>%
                    </div>
                    
                    <!-- Stock Update Form -->
                    <form method="POST" style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                        <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                        <input type="number" name="stock" class="form-control" value="<?php echo $service['stock']; ?>" min="0" style="flex: 1;">
                        <button type="submit" name="update_stock" class="btn btn-sm btn-info">Update Stock</button>
                    </form>
                    
                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-sm btn-primary" style="flex: 1;" onclick='openEditModal(<?php echo json_encode($service); ?>)'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" style="flex: 1;" onsubmit="return confirm('Delete this service? This cannot be undone.');">
                            <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                            <input type="hidden" name="delete_service" value="1">
                            <button type="submit" class="btn btn-sm btn-danger" style="width: 100%;">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <!-- Add Service Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #5a5a5a;">➕ Add New Service</h2>
            
            <form method="POST">
                <div class="form-group">
                    <label for="name">Service Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="price">Selling Price (₱) *</label>
                        <input type="number" id="price" name="price" class="form-control" min="0" step="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cost">Cost Price (₱)</label>
                        <input type="number" id="cost" name="cost" class="form-control" min="0" step="1" value="0">
                    </div>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="stock">Initial Stock</label>
                        <input type="number" id="stock" name="stock" class="form-control" min="0" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="manicure">Manicure</option>
                            <option value="art">Nail Art</option>
                            <option value="extensions">Extensions</option>
                            <option value="addon">Add-on</option>
                            <option value="pedicure">Pedicure</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="add_service" class="btn btn-primary" style="width: 100%;">Add Service</button>
            </form>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #5a5a5a;">✏️ Edit Service</h2>
            
            <form method="POST">
                <input type="hidden" id="edit_id" name="service_id">
                
                <div class="form-group">
                    <label for="edit_name">Service Name *</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="edit_price">Selling Price (₱)</label>
                        <input type="number" id="edit_price" name="price" class="form-control" min="0" step="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_cost">Cost Price (₱)</label>
                        <input type="number" id="edit_cost" name="cost" class="form-control" min="0" step="1">
                    </div>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="edit_stock">Stock</label>
                        <input type="number" id="edit_stock" name="stock" class="form-control" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_category">Category</label>
                        <select id="edit_category" name="category" class="form-control">
                            <option value="manicure">Manicure</option>
                            <option value="art">Nail Art</option>
                            <option value="extensions">Extensions</option>
                            <option value="addon">Add-on</option>
                            <option value="pedicure">Pedicure</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="update_service" class="btn btn-primary" style="width: 100%;">Update Service</button>
            </form>
        </div>
    </div>

    <script>
        // Error handling
        window.onerror = function(msg, url, line) {
            console.log("JavaScript Error: " + msg + " at line " + line);
            return true;
        };

        // Mobile menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });

        // Add Modal Functions
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        // Edit Modal Functions
        function openEditModal(service) {
            try {
                document.getElementById('edit_id').value = service.service_id;
                document.getElementById('edit_name').value = service.service_name;
                document.getElementById('edit_description').value = service.description || '';
                document.getElementById('edit_price').value = service.price;
                document.getElementById('edit_cost').value = service.cost || 0;
                document.getElementById('edit_stock').value = service.stock || 0;
                document.getElementById('edit_category').value = service.category || 'manicure';
                document.getElementById('editModal').style.display = 'block';
            } catch (e) {
                console.error("Error opening edit modal:", e);
                alert("Error opening edit form. Please try again.");
            }
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) {
                closeAddModal();
            }
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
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