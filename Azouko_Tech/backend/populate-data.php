<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Populating database with sample data...\n";
    
    // Check orders table
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $orderCount = $stmt->fetchColumn();
    
    if ($orderCount == 0) {
        echo "Creating sample orders...\n";
        
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, billing_address, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        
        $orders = [
            [2, 759.00, 'completed', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-2 days'))],
            [2, 23.00, 'pending', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-1 day'))],
            [2, 75.00, 'completed', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-3 days'))],
            [2, 35.50, 'pending', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-12 hours'))]
        ];
        
        foreach ($orders as $order) {
            $stmt->execute($order);
        }
        echo "✓ Created " . count($orders) . " sample orders\n";
    } else {
        echo "✓ Orders table already has $orderCount records\n";
    }
    
    // Check investments table
    $stmt = $pdo->query("SELECT COUNT(*) FROM investments");
    $investmentCount = $stmt->fetchColumn();
    
    if ($investmentCount == 0) {
        echo "Creating sample investments...\n";
        
        $stmt = $pdo->prepare("INSERT INTO investments (investor_name, investor_email, amount, type, status, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $investments = [
            ['John Doe', 'john@example.com', 1000.00, 'investment', 'confirmed', 'Excited about the project!', date('Y-m-d H:i:s', strtotime('-5 days'))],
            ['Jane Smith', 'jane@example.com', 500.00, 'donation', 'confirmed', 'Supporting innovation', date('Y-m-d H:i:s', strtotime('-4 days'))],
            ['Bob Johnson', 'bob@example.com', 750.00, 'investment', 'pending', 'Looking forward to updates', date('Y-m-d H:i:s', strtotime('-1 day'))],
            ['Alice Brown', 'alice@example.com', 250.00, 'donation', 'confirmed', 'Great initiative!', date('Y-m-d H:i:s', strtotime('-3 days'))],
            ['Charlie Wilson', 'charlie@example.com', 1200.00, 'investment', 'pending', 'Potential for growth', date('Y-m-d H:i:s', strtotime('-6 hours'))]
        ];
        
        foreach ($investments as $investment) {
            $stmt->execute($investment);
        }
        echo "✓ Created " . count($investments) . " sample investments\n";
    } else {
        echo "✓ Investments table already has $investmentCount records\n";
    }
    
    // Check products table
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $productCount = $stmt->fetchColumn();
    
    if ($productCount < 5) {
        echo "Adding more sample products...\n";
        
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, short_description, category, subcategory, price, stock_quantity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $additionalProducts = [
            ['Raspberry Pi 4', 'raspberry-pi-4', 'Single-board computer for projects', '8GB RAM, 64-bit quad-core', 'electronics', 'computers', 75.00, 25, 'active'],
            ['ESP32 DevKit', 'esp32-devkit', 'WiFi and Bluetooth enabled microcontroller', 'Dual-core processor with WiFi', 'arduino', 'boards', 12.50, 100, 'active'],
            ['DJI Air 2S', 'dji-air-2s', 'Advanced drone with 1-inch sensor', '5.4K Video, 1-inch sensor', 'drones', 'professional', 999.00, 8, 'active']
        ];
        
        foreach ($additionalProducts as $product) {
            $stmt->execute($product);
        }
        echo "✓ Added " . count($additionalProducts) . " more products\n";
    } else {
        echo "✓ Products table already has $productCount records\n";
    }
    
    echo "\n🎉 Database population completed!\n";
    echo "The admin dashboard should now display live data.\n";
    
    // Show final counts
    echo "\nFinal record counts:\n";
    $tables = ['users', 'orders', 'investments', 'announcements', 'products'];
    foreach($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "- $table: $count records\n";
    }
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
