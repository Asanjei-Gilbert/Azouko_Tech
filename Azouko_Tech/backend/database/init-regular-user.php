<?php
/**
 * Initialize Regular Test User
 * Creates a regular test user for development purposes
 */

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "Database connected successfully!\n";
    
    // Check if regular test user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['user@azouko.tech']);
    
    if ($stmt->rowCount() > 0) {
        echo "Regular test user already exists.\n";
        exit(0);
    }
    
    // Create regular test user
    $passwordHash = password_hash('user123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password_hash, first_name, last_name, role, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        'user',
        'user@azouko.tech',
        $passwordHash,
        'Regular',
        'User',
        'user',
        'active'
    ]);
    
    if ($result) {
        echo "Regular test user created successfully!\n";
        echo "Email: user@azouko.tech\n";
        echo "Password: user123\n";
        echo "Role: user\n";
    } else {
        echo "Failed to create regular test user.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 