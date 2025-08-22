<?php
echo "Starting simple test...\n";

try {
    $host = 'localhost';
    $dbname = 'azouko_tech';
    $username = 'root';
    $password = '';
    
    echo "Connecting to database...\n";
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Database connected!\n";
    
    // Check users table
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "✓ Users table has $count records\n";
    
    // List users
    $stmt = $pdo->query("SELECT username, email, role FROM users LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✓ Users found:\n";
    foreach ($users as $user) {
        echo "  - {$user['username']} ({$user['email']}) - {$user['role']}\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "✗ General error: " . $e->getMessage() . "\n";
}

echo "Test completed.\n";
?> 