<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: Starting...<br>";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
echo "Step 2: Session started<br>";

require_once '../config/database.php';
echo "Step 3: Database loaded<br>";

require_once '../includes/functions.php';
echo "Step 4: Functions loaded<br>";

if (!isset($_SESSION['user_id'])) {
    die("Step 5: Not logged in - redirecting");
}
echo "Step 5: User is logged in (ID: " . $_SESSION['user_id'] . ")<br>";

$db = getDB();
echo "Step 6: Got DB connection<br>";

// Test a simple query
try {
    $test = $db->query("SELECT 1")->fetch();
    echo "Step 7: Basic query works<br>";
} catch (Exception $e) {
    die("Step 7 failed: " . $e->getMessage());
}

// Check if employees table exists
try {
    $result = $db->query("SHOW TABLES LIKE 'employees'");
    if ($result->rowCount() > 0) {
        echo "Step 8: employees table exists<br>";
    } else {
        die("Step 8: employees table does NOT exist!");
    }
} catch (Exception $e) {
    die("Step 8 error: " . $e->getMessage());
}

// Try the actual query from employees.php
try {
    $query = "SELECT e.*, 
              COUNT(DISTINCT t.transaction_id) as total_transactions,
              COALESCE(SUM(t.total), 0) as total_sales,
              COALESCE(SUM(t.profit), 0) as total_profit
              FROM employees e
              LEFT JOIN transactions t ON e.employee_id = t.employee_id AND t.status = 'completed'
              GROUP BY e.employee_id
              ORDER BY e.role, e.full_name";
    
    echo "Step 9: Running query...<br>";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Step 10: Query successful, found " . count($employees) . " employees<br>";
    
} catch (Exception $e) {
    die("Step 9/10 failed: " . $e->getMessage());
}

echo "<h1>All checks passed! The PHP is working.</h1>";
echo "<p><a href='employees.php'>Try full employees.php now</a></p>";