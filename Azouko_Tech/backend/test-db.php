<?php
/**
 * Simple Database Test Script
 */

require_once __DIR__ . '/config/database.php';

try {
    echo "Testing database connection...\n";
    
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "✓ Database connected successfully!\n";
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "✗ Users table does not exist!\n";
        exit(1);
    }
    
    echo "✓ Users table exists\n";
    
    // Check users in the database
    $stmt = $pdo->query("SELECT id, username, email, role, status FROM users");
    $users = $stmt->fetchAll();
    
    echo "✓ Found " . count($users) . " users:\n";
    foreach ($users as $user) {
        echo "  - ID: {$user['id']}, Username: {$user['username']}, Email: {$user['email']}, Role: {$user['role']}, Status: {$user['status']}\n";
    }
    
    // Test specific user lookup
    echo "\nTesting user lookup by username 'admin':\n";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $adminUser = $stmt->fetch();
    
    if ($adminUser) {
        echo "✓ Admin user found:\n";
        echo "  - Username: {$adminUser['username']}\n";
        echo "  - Email: {$adminUser['email']}\n";
        echo "  - Role: {$adminUser['role']}\n";
        echo "  - Status: {$adminUser['status']}\n";
        
        // Test password verification
        echo "\nTesting password verification:\n";
        if (password_verify('admin123', $adminUser['password_hash'])) {
            echo "✓ Password 'admin123' is correct!\n";
        } else {
            echo "✗ Password 'admin123' is incorrect!\n";
        }
    } else {
        echo "✗ Admin user not found!\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
?> 