<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing error reporting...<br>";

// Try to include database
require_once '../config/database.php';
echo "✓ Database config loaded<br>";

require_once '../includes/functions.php';
echo "✓ Functions loaded<br>";

$db = getDB();
echo "✓ Database connected<br>";

echo "All good!";
?>