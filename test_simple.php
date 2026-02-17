<?php
// Enable errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple test page
echo "<h1>Admin Test Page</h1>";

// Test database connection
try {
    require_once '../config/database.php';
    echo "✓ Database config loaded<br>";
    
    $db = getDB();
    echo "✓ Database connected<br>";
    
    // Test query
    $query = "SELECT COUNT(*) as count FROM settings";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Settings table has " . $result['count'] . " records<br>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}

// Test session
session_start();
$_SESSION['test'] = 'working';
echo "✓ Session test: " . ($_SESSION['test'] ?? 'not working') . "<br>";

echo "<hr>";
echo "<p>If you see this, PHP is working correctly!</p>";
echo "<p><a href='appointments.php'>Try Appointments Page</a></p>";
?>