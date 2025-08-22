<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Populating orders table...\n";
    
    // Create sample orders
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, total_amount, final_amount, status, payment_method, payment_status, shipping_address, billing_address, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $orders = [
        ['ORD-001', 2, 759.00, 759.00, 'completed', 'paypal', 'paid', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['ORD-002', 2, 23.00, 23.00, 'pending', 'paypal', 'pending', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['ORD-003', 2, 75.00, 75.00, 'completed', 'paypal', 'paid', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['ORD-004', 2, 35.50, 35.50, 'pending', 'paypal', 'pending', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-12 hours'))]
    ];
    
    foreach ($orders as $order) {
        $stmt->execute($order);
    }
    
    echo "✓ Created " . count($orders) . " sample orders\n";
    
    // Verify
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $count = $stmt->fetchColumn();
    echo "Total orders in database: $count\n";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
