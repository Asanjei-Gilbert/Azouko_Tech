<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Tables in database:\n";
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll();
    
    foreach($tables as $table) {
        echo "- " . $table[0] . "\n";
    }
    
    // Check if key tables exist
    $requiredTables = ['users', 'orders', 'investments', 'announcements', 'products'];
    
    echo "\nChecking required tables:\n";
    foreach($requiredTables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ $table table exists\n";
            
            // Count records
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "  - Records: $count\n";
        } else {
            echo "✗ $table table missing\n";
        }
    }
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
