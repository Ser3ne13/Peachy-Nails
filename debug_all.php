<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Admin Panel Debugger</h1>";

// Check PHP version
echo "<h3>PHP Version: " . phpversion() . "</h3>";

// Check session
session_start();
echo "<h3>Session</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session data: <pre>" . print_r($_SESSION, true) . "</pre>";

// Check database connection
echo "<h3>Database</h3>";
try {
    require_once '../config/database.php';
    echo "✓ database.php loaded<br>";
    
    $db = getDB();
    echo "✓ Database connected<br>";
    
    // List all tables
    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables in database: " . implode(', ', $tables) . "<br>";
    
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

// Check includes
echo "<h3>Includes</h3>";
$includes = ['../includes/functions.php'];
foreach ($includes as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists<br>";
        require_once $file;
        echo "  - isLoggedIn() function: " . (function_exists('isLoggedIn') ? '✓' : '✗') . "<br>";
        echo "  - getSetting() function: " . (function_exists('getSetting') ? '✓' : '✗') . "<br>";
    } else {
        echo "✗ $file MISSING<br>";
    }
}

// Check current file permissions
echo "<h3>File Permissions</h3>";
$current_file = __FILE__;
echo "Current file: $current_file<br>";
echo "Readable: " . (is_readable($current_file) ? '✓' : '✗') . "<br>";
echo "Writable: " . (is_writable($current_file) ? '✓' : '✗') . "<br>";

// Check memory limit
echo "<h3>PHP Settings</h3>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";
echo "display_errors: " . ini_get('display_errors') . "<br>";
echo "error_reporting: " . error_reporting() . "<br>";

echo "<hr>";
echo "<h2>Test Links</h2>";
echo "<ul>";
echo "<li><a href='test_tables.php'>Test Tables</a></li>";
echo "<li><a href='employees_debug.php'>Debug Employees</a></li>";
echo "<li><a href='employees.php'>Employees Page</a></li>";
echo "<li><a href='inventory.php'>Inventory Page</a></li>";
echo "<li><a href='pos.php'>POS Page</a></li>";
echo "<li><a href='sales.php'>Sales Page</a></li>";
echo "</ul>";
?>