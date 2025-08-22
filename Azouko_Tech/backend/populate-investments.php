<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Populating investments table...\n";
    
    // Create sample investments
    $stmt = $pdo->prepare("INSERT INTO investments (investor_name, investor_email, amount, type, status, payment_method, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $investments = [
        ['John Doe', 'john@example.com', 1000.00, 'investment', 'confirmed', 'paypal', 'Excited about the project!', date('Y-m-d H:i:s', strtotime('-5 days'))],
        ['Jane Smith', 'jane@example.com', 500.00, 'donation', 'confirmed', 'paypal', 'Supporting innovation', date('Y-m-d H:i:s', strtotime('-4 days'))],
        ['Bob Johnson', 'bob@example.com', 750.00, 'investment', 'pending', 'paypal', 'Looking forward to updates', date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['Alice Brown', 'alice@example.com', 250.00, 'donation', 'confirmed', 'paypal', 'Great initiative!', date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['Charlie Wilson', 'charlie@example.com', 1200.00, 'investment', 'pending', 'paypal', 'Potential for growth', date('Y-m-d H:i:s', strtotime('-6 hours'))]
    ];
    
    foreach ($investments as $investment) {
        $stmt->execute($investment);
    }
    
    echo "✓ Created " . count($investments) . " sample investments\n";
    
    // Verify
    $stmt = $pdo->query("SELECT COUNT(*) FROM investments");
    $count = $stmt->fetchColumn();
    echo "Total investments in database: $count\n";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>

