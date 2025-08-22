<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Orders table structure:\n";
    $stmt = $pdo->query('DESCRIBE orders');
    $columns = $stmt->fetchAll();
    
    foreach($columns as $col) {
        echo $col['Field'] . ' - ' . $col['Type'] . ' - ' . $col['Key'] . ' - ' . $col['Null'] . ' - ' . $col['Default'] . "\n";
    }
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
