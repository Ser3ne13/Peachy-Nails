<?php
// admin.php - Admin Login Page
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: admin/dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        $db = getDB();
        $query = "SELECT * FROM employees WHERE username = :username AND role = 'Manager'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // 🔐 VERIFY HASHED PASSWORD
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['employee_id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    header('Location: admin/dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid password';
                }
        } else {
            $error = 'Invalid username';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peachy Nails Studio - Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <i class="fas fa-spa"></i>
            </div>
            <h1>Peachy Nails Studio</h1>
            <p>Admin & POS System – Please sign in to continue</p>
            
            <?php if ($error): ?>
                <div class="error-message" style="display: block; color: #F44336; margin-bottom: 1rem;"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" value="admin" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" value="peachy123" required>
                </div>
                
                <button type="submit" class="login-btn">Sign In</button>
            </form>
            
            <div style="margin-top: 2rem; font-size: 0.9rem; color: #777;">
                <p><strong>Demo Credentials:</strong></p>
                <p>Username: admin</p>
                <p>Password: peachy123</p>
            </div>
        </div>
    </div>
</body>
</html>