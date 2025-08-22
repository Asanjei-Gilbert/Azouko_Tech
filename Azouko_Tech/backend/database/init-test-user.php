<?php
/**
 * Initialize Test User
 * Creates a test user for development purposes
 */

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Database connected successfully!\n";
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "Users table does not exist. Please run the schema.sql first.\n";
        exit(1);
    }
    
    echo "Users table exists.\n";
    
    // Check if test user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@azouko.tech']);
    
    if ($stmt->rowCount() > 0) {
        echo "Test user already exists.\n";
        exit(0);
    }
    
    // Create test user
    $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password_hash, first_name, last_name, role, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        'admin',
        'admin@azouko.tech',
        $passwordHash,
        'Admin',
        'User',
        'admin',
        'active'
    ]);
    
    if ($result) {
        echo "Test user created successfully!\n";
        echo "Email: admin@azouko.tech\n";
        echo "Password: admin123\n";
        echo "Role: admin\n";
    } else {
        echo "Failed to create test user.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 