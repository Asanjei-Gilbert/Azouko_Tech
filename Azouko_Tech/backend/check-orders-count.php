<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    $stmt = $pdo->query('SELECT COUNT(*) FROM orders');
    $count = $stmt->fetchColumn();
    echo "Total orders: $count\n";
    
    if ($count > 0) {
        $stmt = $pdo->query('SELECT id, order_number, status, total_amount, created_at FROM orders LIMIT 5');
        $orders = $stmt->fetchAll();
        echo "\nRecent orders:\n";
        foreach($orders as $order) {
            echo "- ID: {$order['id']}, Number: {$order['order_number']}, Status: {$order['status']}, Amount: \${$order['total_amount']}, Date: {$order['created_at']}\n";
        }
    }
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
