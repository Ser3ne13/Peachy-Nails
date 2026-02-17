<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

echo "<h1>Database Table Check</h1>";

$db = getDB();

$tables = [
    'employees',
    'services',
    'transactions',
    'clients',
    'appointments',
    'settings'
];

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Table</th><th>Status</th><th>Columns</th></tr>";

foreach ($tables as $table) {
    echo "<tr>";
    echo "<td><strong>$table</strong></td>";
    
    try {
        // Check if table exists
        $result = $db->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            echo "<td style='color:green'>✓ Exists</td>";
            
            // Show columns
            $columns = $db->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
            $col_names = array_column($columns, 'Field');
            echo "<td>" . implode(', ', $col_names) . "</td>";
        } else {
            echo "<td style='color:red'>✗ Missing</td>";
            echo "<td>-</td>";
        }
    } catch (Exception $e) {
        echo "<td style='color:red'>Error: " . $e->getMessage() . "</td>";
        echo "<td>-</td>";
    }
    
    echo "</tr>";
}
echo "</table>";
?>