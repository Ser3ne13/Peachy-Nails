<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in!");
}

$db = getDB();

// Simple query without the complex JOIN
$query = "SELECT * FROM employees";
$stmt = $db->prepare($query);
$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h1>Test Employees Query</h1>";
echo "<pre>";
print_r($employees);
echo "</pre>";
echo "<p>If you see employee data above, the query works!</p>";