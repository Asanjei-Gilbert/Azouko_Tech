<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Starting database initialization...\n";
    
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "✓ Database connected successfully!\n";
    
    // Read and execute the schema
    echo "Creating database tables...\n";
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    
    // Split schema into individual statements
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !str_starts_with($statement, '--')) {
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "⚠ Warning: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "✓ Database tables created!\n";
    
    // Check if we need to populate with sample data
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    
    if ($userCount == 0) {
        echo "Populating database with sample data...\n";
        
        // Create admin user
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, role, status, email_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@azouko.tech', $adminPassword, 'Admin', 'User', 'admin', 'active', true]);
        echo "✓ Admin user created\n";
        
        // Create regular users
        $regularPassword = password_hash('user123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, role, status, email_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(['user1', 'user1@azouko.tech', $regularPassword, 'John', 'Doe', 'user', 'active', true]);
        $stmt->execute(['user2', 'user2@azouko.tech', $regularPassword, 'Jane', 'Smith', 'user', 'active', true]);
        echo "✓ Regular users created\n";
        
        // Create sample products
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, short_description, category, subcategory, price, stock_quantity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $products = [
            ['DJI Mini 3 Pro', 'dji-mini-3-pro', 'Professional drone with 4K camera', '4K Drone with Obstacle Avoidance', 'drones', 'professional', 759.00, 15, 'active'],
            ['Arduino Uno R3', 'arduino-uno-r3', 'Standard Arduino development board', 'Microcontroller for DIY projects', 'arduino', 'boards', 23.00, 50, 'active']
        ];
        foreach ($products as $product) {
            $stmt->execute($product);
        }
        echo "✓ Sample products created\n";
        
        // Create sample orders
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, billing_address, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        $orders = [
            [2, 759.00, 'completed', '123 Main St, City, Country', '123 Main St, City, Country', date('Y-m-d H:i:s', strtotime('-2 days'))],
            [3, 23.00, 'pending', '456 Oak Ave, Town, Country', '456 Oak Ave, Town, Country', date('Y-m-d H:i:s', strtotime('-1 day'))]
        ];
        foreach ($orders as $order) {
            $stmt->execute($order);
        }
        echo "✓ Sample orders created\n";
        
        // Create sample investments
        $stmt = $pdo->prepare("INSERT INTO investments (investor_name, investor_email, amount, type, status, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $investments = [
            ['John Doe', 'john@example.com', 1000.00, 'investment', 'confirmed', 'Excited about the project!', date('Y-m-d H:i:s', strtotime('-5 days'))],
            ['Jane Smith', 'jane@example.com', 500.00, 'donation', 'pending', 'Supporting innovation', date('Y-m-d H:i:s', strtotime('-1 day'))]
        ];
        foreach ($investments as $investment) {
            $stmt->execute($investment);
        }
        echo "✓ Sample investments created\n";
        
        // Create sample announcements
        $stmt = $pdo->prepare("INSERT INTO announcements (title_en, title_fr, content_en, content_fr, created_at) VALUES (?, ?, ?, ?, ?)");
        $announcements = [
            ['New Product Launch Coming Soon!', 'Nouveau Produit Bientôt Disponible!', 'We are excited to announce the launch of our latest drone technology.', 'Nous sommes ravis d\'annoncer le lancement de notre dernière technologie de drone.', date('Y-m-d H:i:s', strtotime('-2 days'))],
            ['Website Maintenance Notice', 'Avis de Maintenance du Site Web', 'Our website will be under maintenance on Sunday from 2-4 AM.', 'Notre site web sera en maintenance dimanche de 2h à 4h du matin.', date('Y-m-d H:i:s', strtotime('-1 day'))]
        ];
        foreach ($announcements as $announcement) {
            $stmt->execute($announcement);
        }
        echo "✓ Sample announcements created\n";
        
        echo "\n🎉 Database initialization completed successfully!\n";
        echo "\nLogin Credentials:\n";
        echo "Admin: admin@azouko.tech / admin123\n";
        echo "User: user1@azouko.tech / user123\n";
        echo "\nThe admin dashboard should now display live data!\n";
        
    } else {
        echo "✓ Database already contains data. Skipping sample data creation.\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
?>