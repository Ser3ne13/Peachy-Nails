<?php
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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_employee'])) {
        $name = sanitize($_POST['name'] ?? '');
        $role = sanitize($_POST['role'] ?? '');
        $commission = floatval($_POST['commission_rate'] ?? 0);
        $salary = floatval($_POST['salary'] ?? 0);
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? 'peachy123';
        
        if (!empty($name) && !empty($role)) {
            $photo_path = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload_result = uploadPhoto($_FILES['photo'], 'employees');
                if ($upload_result) {
                    $photo_path = $upload_result;
                }
            }
            
            $query = "INSERT INTO employees (full_name, role, commission_rate, monthly_salary, photo_path, username, password) 
                      VALUES (:name, :role, :commission, :salary, :photo, :username, :password)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':commission', $commission);
            $stmt->bindParam(':salary', $salary);
            $stmt->bindParam(':photo', $photo_path);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);
            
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

// Get all employees
$query = "SELECT * FROM employees ORDER BY role, full_name";
$stmt = $db->prepare($query);
$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .dashboard-container { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            transition: 0.3s;
        }
        .sidebar .logo-area {
            padding: 20px;
            border-bottom: 1px solid #eee;
            font-size: 1.3rem;
            font-weight: bold;
        }
        .sidebar .logo-area span { color: #FF9AA2; }
        .sidebar .nav-menu { padding: 20px 0; }
        .sidebar .nav-item {
            display: block;
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar .nav-item:hover {
            background: rgba(255,154,162,0.1);
            color: #FF9AA2;
        }
        .sidebar .nav-item.active {
            background: rgba(255,154,162,0.1);
            color: #FF9AA2;
            border-left: 3px solid #FF9AA2;
        }
        .sidebar .nav-icon { width: 30px; display: inline-block; }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }
        
        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .admin-info { display: flex; align-items: center; gap: 20px; }
        .current-date {
            background: #E2F0CB;
            padding: 8px 15px;
            border-radius: 10px;
        }
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .admin-avatar {
            width: 40px;
            height: 40px;
            background: #FF9AA2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .menu-toggle { display: none; cursor: pointer; }
        
        /* Tables */
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #f0f0f0;
            color: #555;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        tr:hover { background: rgba(255,154,162,0.03); }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-primary {
            background: linear-gradient(to right, #FF9AA2, #FFB7B2);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,154,162,0.3);
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.9rem;
            margin: 0 2px;
        }
        .btn-info {
            background: rgba(33,150,243,0.1);
            color: #2196F3;
        }
        .btn-info:hover {
            background: #2196F3;
            color: white;
        }
        .btn-danger {
            background: rgba(244,67,54,0.1);
            color: #f44336;
        }
        .btn-danger:hover {
            background: #f44336;
            color: white;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
        }
        .close {
            float: right;
            font-size: 28px;
            cursor: pointer;
        }
        .close:hover { color: #FF9AA2; }
        
        /* Form */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        .form-control:focus {
            outline: none;
            border-color: #FF9AA2;
        }
        
        /* Alert */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo-area">
                <i class="fas fa-spa" style="color: #FF9AA2; margin-right: 10px;"></i>
                <span>Peachy <span>POS</span></span>
            </div>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item"><i class="fas fa-chart-bar nav-icon"></i> Dashboard</a>
                <a href="pos.php" class="nav-item"><i class="fas fa-cash-register nav-icon"></i> Point of Sale</a>
                <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check nav-icon"></i> Appointments</a>
                <a href="sales.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Sales History</a>
                <a href="inventory.php" class="nav-item"><i class="fas fa-boxes nav-icon"></i> Inventory</a>
                <a href="employees.php" class="nav-item active"><i class="fas fa-user-tie nav-icon"></i> Employees</a>
                <a href="clients.php" class="nav-item"><i class="fas fa-users nav-icon"></i> Clients</a>
                <a href="settings.php" class="nav-item"><i class="fas fa-cog nav-icon"></i> Settings</a>
                <a href="../logout.php" class="nav-item"><i class="fas fa-sign-out-alt nav-icon"></i> Logout</a>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <div class="page-title">
                    <h1>Employee Management</h1>
                    <p>Manage staff, roles, and commissions</p>
                </div>
                <div class="admin-info">
                    <div class="menu-toggle" id="menu-toggle"><i class="fas fa-bars"></i></div>
                    <div class="current-date"><?php echo date('l, F j, Y'); ?></div>
                    <div class="admin-profile">
                        <div class="admin-avatar"><?php echo $user_initial; ?></div>
                        <div class="admin-name"><?php echo $user_name; ?></div>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <div style="margin: 20px 0;">
                <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">
                    <i class="fas fa-plus"></i> Add Employee
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Username</th>
                            <th>Commission</th>
                            <th>Salary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($emp['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($emp['role']); ?></td>
                            <td><?php echo htmlspecialchars($emp['username'] ?? '-'); ?></td>
                            <td><?php echo $emp['commission_rate'] ? $emp['commission_rate'] . '%' : '-'; ?></td>
                            <td><?php echo $emp['monthly_salary'] ? '₱' . number_format($emp['monthly_salary']) : '-'; ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick='editEmployee(<?php echo json_encode($emp); ?>)'>Edit</button>
                                <?php if ($emp['employee_id'] != $_SESSION['user_id']): ?>
                                <button class="btn btn-sm btn-danger" onclick="deleteEmployee(<?php echo $emp['employee_id']; ?>)">Delete</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h2 style="margin-bottom: 20px;">Add Employee</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="Manager">Manager</option>
                        <option value="Cashier">Cashier</option>
                        <option value="Nail Technician">Nail Technician</option>
                        <option value="Cleaner">Cleaner</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Commission Rate (%)</label>
                    <input type="number" name="commission_rate" class="form-control" value="0" min="0" max="50" step="0.5">
                </div>
                <div class="form-group">
                    <label>Monthly Salary (₱)</label>
                    <input type="number" name="salary" class="form-control" value="0" min="0" step="100">
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" class="form-control" value="peachy123">
                </div>
                <div class="form-group">
                    <label>Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>
                <button type="submit" name="add_employee" class="btn btn-primary" style="width: 100%;">Add Employee</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h2 style="margin-bottom: 20px;">Edit Employee</h2>
            <form method="POST">
                <input type="hidden" name="employee_id" id="edit_id">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" id="edit_role" class="form-control" required>
                        <option value="Manager">Manager</option>
                        <option value="Cashier">Cashier</option>
                        <option value="Nail Technician">Nail Technician</option>
                        <option value="Cleaner">Cleaner</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Commission Rate (%)</label>
                    <input type="number" name="commission_rate" id="edit_commission" class="form-control" min="0" max="50" step="0.5">
                </div>
                <div class="form-group">
                    <label>Monthly Salary (₱)</label>
                    <input type="number" name="salary" id="edit_salary" class="form-control" min="0" step="100">
                </div>
                <button type="submit" name="update_employee" class="btn btn-primary" style="width: 100%;">Update Employee</button>
            </form>
        </div>
    </div>

    <!-- Delete Form -->
    <form id="deleteForm" method="POST" style="display:none;">
        <input type="hidden" name="employee_id" id="delete_id">
        <input type="hidden" name="delete_employee" value="1">
    </form>

    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });

        function editEmployee(emp) {
            document.getElementById('edit_id').value = emp.employee_id;
            document.getElementById('edit_name').value = emp.full_name;
            document.getElementById('edit_role').value = emp.role;
            document.getElementById('edit_commission').value = emp.commission_rate || 0;
            document.getElementById('edit_salary').value = emp.monthly_salary || 0;
            document.getElementById('editModal').style.display = 'block';
        }

        function deleteEmployee(id) {
            if (confirm('Are you sure you want to delete this employee?')) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) {
                document.getElementById('addModal').style.display = 'none';
            }
            if (event.target == document.getElementById('editModal')) {
                document.getElementById('editModal').style.display = 'none';
            }
        }

        // Auto-hide alerts
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 3000);
    </script>
</body>
</html>