<?php
// admin/employees.php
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

// Handle add/edit/delete employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_employee'])) {
        // Add new employee
        $name = sanitize($_POST['name'] ?? '');
        $role = sanitize($_POST['role'] ?? '');
        $commission = floatval($_POST['commission_rate'] ?? 0);
        $salary = floatval($_POST['salary'] ?? 0);
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? 'peachy123'; // Default password
        
        if (!empty($name) && !empty($role)) {
            // Handle photo upload
            $photo_path = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadPhoto($_FILES['photo'], 'employees');
                if ($upload_result) {
                    $photo_path = $upload_result;
                }
            }
            
            // 🔐 HASH THE PASSWORD
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO employees (full_name, role, commission_rate, monthly_salary, photo_path, username, password) 
                      VALUES (:name, :role, :commission, :salary, :photo, :username, :password)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':commission', $commission);
            $stmt->bindParam(':salary', $salary);
            $stmt->bindParam(':photo', $photo_path);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashed_password); // ← USE HASHED PASSWORD
            
            if ($stmt->execute()) {
                $message = 'Employee added successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error adding employee.';
                $messageType = 'error';
            }
        } else {
            $message = 'Name and role are required.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_employee'])) {
        // Update existing employee
        $id = intval($_POST['employee_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $role = sanitize($_POST['role'] ?? '');
        $commission = floatval($_POST['commission_rate'] ?? 0);
        $salary = floatval($_POST['salary'] ?? 0);
        
        if ($id > 0 && !empty($name)) {
            $query = "UPDATE employees SET full_name = :name, role = :role, commission_rate = :commission, monthly_salary = :salary WHERE employee_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':commission', $commission);
            $stmt->bindParam(':salary', $salary);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $message = 'Employee updated successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error updating employee.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['delete_employee'])) {
        $id = intval($_POST['employee_id'] ?? 0);
        
        if ($id > 0) {
            // Don't allow deleting yourself
            if ($id == $_SESSION['user_id']) {
                $message = 'You cannot delete your own account!';
                $messageType = 'error';
            } else {
                $query = "DELETE FROM employees WHERE employee_id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
                
                if ($stmt->execute()) {
                    $message = 'Employee deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Error deleting employee.';
                    $messageType = 'error';
                }
            }
        }
    }
}

// Get all employees with their stats
$query = "SELECT e.*, 
          COUNT(DISTINCT t.transaction_id) as total_transactions,
          COALESCE(SUM(t.total), 0) as total_sales,
          COALESCE(SUM(t.profit), 0) as total_profit
          FROM employees e
          LEFT JOIN transactions t ON e.employee_id = t.employee_id AND t.status = 'completed'
          GROUP BY e.employee_id
          ORDER BY e.role, e.full_name";

$stmt = $db->prepare($query);
$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user info for display
$user_name = $_SESSION['user_name'] ?? 'User';
$user_initial = substr($user_name, 0, 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees - Peachy Nails Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .employee-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FF9AA2;
        }
        .employee-photo-placeholder {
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
        .role-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .role-manager { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .role-cashier { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .role-technician { background: rgba(0, 123, 255, 0.1); color: #007bff; }
        .role-cleaner { background: rgba(108, 117, 125, 0.1); color: #6c757d; }
        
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
            max-width: 500px;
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
                <a href="inventory.php" class="nav-item">
                    <div class="nav-icon"><i class="fas fa-boxes"></i></div>
                    <div class="nav-text">Inventory & Pricing</div>
                </a>
                <a href="employees.php" class="nav-item active">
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
                    <h1>Employee Management</h1>
                    <p>Manage staff, roles, and commissions</p>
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

            <!-- Add Employee Button -->
            <div style="margin-bottom: 2rem;">
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Employee
                </button>
            </div>

            <!-- Employees Table -->
            <div class="table-container">
                <h3 class="section-title">Staff Directory</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Username</th>
                            <th>Commission</th>
                            <th>Salary</th>
                            <th>Transactions</th>
                            <th>Total Sales</th>
                            <th>Total Profit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; color: #777; padding: 2rem;">
                                No employees found. Add your first employee!
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($employees as $emp): 
                                $initials = '';
                                $name_parts = explode(' ', $emp['full_name']);
                                foreach ($name_parts as $part) {
                                    if (!empty($part)) $initials .= strtoupper(substr($part, 0, 1));
                                }
                                
                                $roleClass = '';
                                switch($emp['role']) {
                                    case 'Manager': $roleClass = 'role-manager'; break;
                                    case 'Cashier': $roleClass = 'role-cashier'; break;
                                    case 'Nail Technician': $roleClass = 'role-technician'; break;
                                    default: $roleClass = 'role-cleaner';
                                }
                            ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <?php if (!empty($emp['photo_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($emp['photo_path']); ?>" class="employee-photo" alt="<?php echo htmlspecialchars($emp['full_name']); ?>">
                                        <?php else: ?>
                                            <div class="employee-photo-placeholder"><?php echo $initials ?: '?'; ?></div>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($emp['full_name']); ?>
                                    </div>
                                </td>
                                <td><span class="role-badge <?php echo $roleClass; ?>"><?php echo htmlspecialchars($emp['role']); ?></span></td>
                                <td><?php echo htmlspecialchars($emp['username'] ?? '-'); ?></td>
                                <td><?php echo $emp['commission_rate'] ? $emp['commission_rate'] . '%' : '-'; ?></td>
                                <td><?php echo $emp['monthly_salary'] ? '₱' . number_format($emp['monthly_salary']) : '-'; ?></td>
                                <td><?php echo $emp['total_transactions'] ?? 0; ?></td>
                                <td>₱<?php echo number_format($emp['total_sales'] ?? 0); ?></td>
                                <td>₱<?php echo number_format($emp['total_profit'] ?? 0); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-info" onclick='openEditModal(<?php echo json_encode($emp); ?>)'>
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <?php if ($emp['employee_id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                            <input type="hidden" name="employee_id" value="<?php echo $emp['employee_id']; ?>">
                                            <input type="hidden" name="delete_employee" value="1">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Earnings Summary -->
            <div class="cards-grid" style="margin-top: 2rem;">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number"><?php echo count($employees); ?></div>
                            <div class="card-title">Total Staff</div>
                        </div>
                        <div class="card-icon clients">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">
                                <?php 
                                $cashiers = array_filter($employees, function($e) { return $e['role'] == 'Cashier'; });
                                echo count($cashiers);
                                ?>
                            </div>
                            <div class="card-title">Cashiers</div>
                        </div>
                        <div class="card-icon sales">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">
                                <?php 
                                $techs = array_filter($employees, function($e) { return $e['role'] == 'Nail Technician'; });
                                echo count($techs);
                                ?>
                            </div>
                            <div class="card-title">Technicians</div>
                        </div>
                        <div class="card-icon appointments">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-number">
                                ₱<?php 
                                $total_payroll = array_sum(array_column($employees, 'monthly_salary'));
                                echo number_format($total_payroll);
                                ?>
                            </div>
                            <div class="card-title">Monthly Payroll</div>
                        </div>
                        <div class="card-icon profit">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Employee Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #5a5a5a;">➕ Add New Employee</h2>
            
            <form method="POST" enctype="multipart/form-data">
                <!-- Photo Upload -->
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div id="addPhotoPreview" class="photo-upload-placeholder">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <input type="file" id="addPhotoInput" name="photo" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('addPhotoInput').click()" style="margin-top: 0.5rem;">
                        <i class="fas fa-camera"></i> Upload Photo
                    </button>
                </div>
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="">Select Role</option>
                        <option value="Manager">Manager</option>
                        <option value="Cashier">Cashier</option>
                        <option value="Nail Technician">Nail Technician</option>
                        <option value="Cleaner">Cleaner</option>
                    </select>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="commission_rate">Commission Rate (%)</label>
                        <input type="number" id="commission_rate" name="commission_rate" class="form-control" min="0" max="50" step="0.5" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="salary">Monthly Salary (₱)</label>
                        <input type="number" id="salary" name="salary" class="form-control" min="0" step="100" value="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username (for login)</label>
                    <input type="text" id="username" name="username" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="password">Password (default: peachy123)</label>
                    <input type="text" id="password" name="password" class="form-control" value="peachy123">
                </div>
                
                <button type="submit" name="add_employee" class="btn btn-primary" style="width: 100%;">Add Employee</button>
            </form>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #5a5a5a;">✏️ Edit Employee</h2>
            
            <form method="POST">
                <input type="hidden" id="edit_id" name="employee_id">
                
                <div class="form-group">
                    <label for="edit_name">Full Name *</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_role">Role *</label>
                    <select id="edit_role" name="role" class="form-control" required>
                        <option value="Manager">Manager</option>
                        <option value="Cashier">Cashier</option>
                        <option value="Nail Technician">Nail Technician</option>
                        <option value="Cleaner">Cleaner</option>
                    </select>
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="edit_commission">Commission Rate (%)</label>
                        <input type="number" id="edit_commission" name="commission_rate" class="form-control" min="0" max="50" step="0.5">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_salary">Monthly Salary (₱)</label>
                        <input type="number" id="edit_salary" name="salary" class="form-control" min="0" step="100">
                    </div>
                </div>
                
                <button type="submit" name="update_employee" class="btn btn-primary" style="width: 100%;">Update Employee</button>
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
        function openEditModal(employee) {
            try {
                document.getElementById('edit_id').value = employee.employee_id;
                document.getElementById('edit_name').value = employee.full_name;
                document.getElementById('edit_role').value = employee.role;
                document.getElementById('edit_commission').value = employee.commission_rate || 0;
                document.getElementById('edit_salary').value = employee.monthly_salary || 0;
                document.getElementById('editModal').style.display = 'block';
            } catch (e) {
                console.error("Error opening edit modal:", e);
                alert("Error opening edit form. Please try again.");
            }
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Photo preview for add modal
        const addPhotoInput = document.getElementById('addPhotoInput');
        if (addPhotoInput) {
            addPhotoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File is too large. Maximum size is 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const preview = document.getElementById('addPhotoPreview');
                        preview.innerHTML = `<img src="${event.target.result}" class="photo-upload-preview">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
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