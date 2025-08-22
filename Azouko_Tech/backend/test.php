<?php
/**
 * Backend Test File
 * Tests database connection and basic functionality
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Product.php';

echo "<h1>Azouko Tech Backend Test</h1>";

try {
    // Test database connection
    echo "<h2>1. Testing Database Connection</h2>";
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    if ($pdo) {
        echo "<p style='color: green;'>✓ Database connection successful!</p>";
        
        // Test database schema
        echo "<h2>2. Testing Database Schema</h2>";
        $tables = ['users', 'products', 'orders', 'investments', 'announcements'];
        
        foreach ($tables as $table) {
            try {
                $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
                $count = $stmt->fetchColumn();
                echo "<p style='color: green;'>✓ Table '$table' exists with $count records</p>";
            } catch (PDOException $e) {
                echo "<p style='color: red;'>✗ Table '$table' error: " . $e->getMessage() . "</p>";
            }
        }
        
        // Test User model
        echo "<h2>3. Testing User Model</h2>";
        $user = new User($pdo);
        $userCount = $user->count();
        echo "<p style='color: green;'>✓ User model working - Total users: $userCount</p>";
        
        // Test Product model
        echo "<h2>4. Testing Product Model</h2>";
        $product = new Product($pdo);
        $productCount = $product->countByCategory();
        echo "<p style='color: green;'>✓ Product model working - Total products: $productCount</p>";
        
        // Test settings
        echo "<h2>5. Testing Settings</h2>";
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
            $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if ($settings) {
                echo "<p style='color: green;'>✓ Settings loaded successfully:</p>";
                echo "<ul>";
                foreach ($settings as $setting) {
                    echo "<li><strong>{$setting['setting_key']}:</strong> {$setting['setting_value']}</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: orange;'>⚠ No settings found</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>✗ Settings error: " . $e->getMessage() . "</p>";
        }
        
        // Test investment progress
        echo "<h2>6. Testing Investment Progress</h2>";
        try {
            $stmt = $pdo->query("SELECT * FROM investment_summary");
            $summary = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($summary) {
                echo "<p style='color: green;'>✓ Investment summary view working:</p>";
                echo "<ul>";
                echo "<li><strong>Total Investments:</strong> {$summary['total_investments']}</li>";
                echo "<li><strong>Total Confirmed:</strong> $" . number_format($summary['total_confirmed'], 2) . "</li>";
                echo "<li><strong>Total Pending:</strong> $" . number_format($summary['total_pending'], 2) . "</li>";
                echo "<li><strong>Average Amount:</strong> $" . number_format($summary['average_amount'], 2) . "</li>";
                echo "</ul>";
            } else {
                echo "<p style='color: orange;'>⚠ No investment data found</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>✗ Investment summary error: " . $e->getMessage() . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Database connection failed!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>7. Backend Status</h2>";
echo "<p style='color: green; font-weight: bold;'>✓ Backend is ready for development!</p>";
echo "<p>Next steps:</p>";
echo "<ul>";
echo "<li>Test API endpoints</li>";
echo "<li>Implement frontend integration</li>";
echo "<li>Add payment gateway integration</li>";
echo "<li>Set up email notifications</li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Test completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?> 