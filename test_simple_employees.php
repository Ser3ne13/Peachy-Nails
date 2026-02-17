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
$query = "SELECT * FROM employees";
$stmt = $db->prepare($query);
$stmt->execute();
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test</title>
</head>
<body>
    <h1>Employees</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
        </tr>
        <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?php echo $emp['employee_id']; ?></td>
            <td><?php echo $emp['full_name']; ?></td>
            <td><?php echo $emp['role']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>