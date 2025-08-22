-- =====================================================
-- Azouko Tech Database Schema
-- MySQL Database Structure for XAMPP
-- =====================================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `azouko_tech` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `azouko_tech`;

-- =====================================================
-- USERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(20),
    `address` TEXT,
    `city` VARCHAR(50),
    `country` VARCHAR(50) DEFAULT 'Cameroon',
    `profile_image` VARCHAR(255),
    `role` ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    `status` ENUM('active', 'inactive', 'suspended', 'banned') DEFAULT 'active',
    `email_verified` BOOLEAN DEFAULT FALSE,
    `email_verification_token` VARCHAR(255),
    `password_reset_token` VARCHAR(255),
    `password_reset_expires` DATETIME,
    `last_login` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_email` (`email`),
    INDEX `idx_username` (`username`),
    INDEX `idx_role` (`role`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- PRODUCTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(150) UNIQUE NOT NULL,
    `description` TEXT,
    `short_description` VARCHAR(255),
    `category` ENUM('drones', 'arduino', 'electronics', 'software', 'accessories') NOT NULL,
    `subcategory` VARCHAR(50),
    `price` DECIMAL(10,2) NOT NULL,
    `sale_price` DECIMAL(10,2),
    `cost_price` DECIMAL(10,2),
    `sku` VARCHAR(50) UNIQUE,
    `stock_quantity` INT(11) DEFAULT 0,
    `min_stock_level` INT(11) DEFAULT 5,
    `weight` DECIMAL(8,2),
    `dimensions` VARCHAR(100),
    `featured` BOOLEAN DEFAULT FALSE,
    `status` ENUM('active', 'inactive', 'draft', 'archived') DEFAULT 'active',
    `meta_title` VARCHAR(100),
    `meta_description` VARCHAR(255),
    `meta_keywords` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_category` (`category`),
    INDEX `idx_status` (`status`),
    INDEX `idx_featured` (`featured`),
    INDEX `idx_price` (`price`),
    INDEX `idx_stock` (`stock_quantity`),
    INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- PRODUCT_IMAGES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `product_images` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT(11) UNSIGNED NOT NULL,
    `image_url` VARCHAR(255) NOT NULL,
    `alt_text` VARCHAR(100),
    `sort_order` INT(11) DEFAULT 0,
    `is_primary` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_product_id` (`product_id`),
    INDEX `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ORDERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_number` VARCHAR(50) UNIQUE NOT NULL,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    `total_amount` DECIMAL(10,2) NOT NULL,
    `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
    `shipping_amount` DECIMAL(10,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
    `final_amount` DECIMAL(10,2) NOT NULL,
    `currency` VARCHAR(3) DEFAULT 'USD',
    `payment_method` ENUM('paypal', 'orange_money', 'mtn_mobile', 'card', 'bank_transfer') NOT NULL,
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    `payment_transaction_id` VARCHAR(100),
    `shipping_address` TEXT NOT NULL,
    `billing_address` TEXT,
    `shipping_city` VARCHAR(50),
    `shipping_country` VARCHAR(50) DEFAULT 'Cameroon',
    `shipping_phone` VARCHAR(20),
    `notes` TEXT,
    `estimated_delivery` DATE,
    `tracking_number` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_order_number` (`order_number`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_payment_status` (`payment_status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ORDER_ITEMS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT(11) UNSIGNED NOT NULL,
    `product_id` INT(11) UNSIGNED NOT NULL,
    `product_name` VARCHAR(100) NOT NULL,
    `product_sku` VARCHAR(50),
    `quantity` INT(11) NOT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `total_price` DECIMAL(10,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_order_id` (`order_id`),
    INDEX `idx_product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INVESTMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `investments` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `investor_name` VARCHAR(100) NOT NULL,
    `investor_email` VARCHAR(100),
    `investor_phone` VARCHAR(20),
    `investor_company` VARCHAR(100),
    `amount` DECIMAL(12,2) NOT NULL,
    `currency` VARCHAR(3) DEFAULT 'USD',
    `type` ENUM('investment', 'donation', 'sponsorship', 'partnership') NOT NULL,
    `status` ENUM('pending', 'confirmed', 'rejected', 'cancelled') DEFAULT 'pending',
    `payment_method` ENUM('paypal', 'orange_money', 'mtn_mobile', 'bank_transfer', 'card') NOT NULL,
    `payment_transaction_id` VARCHAR(100),
    `notes` TEXT,
    `receipt_sent` BOOLEAN DEFAULT FALSE,
    `receipt_sent_at` DATETIME,
    `approved_by` INT(11) UNSIGNED,
    `approved_at` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_investor_email` (`investor_email`),
    INDEX `idx_type` (`type`),
    INDEX `idx_status` (`status`),
    INDEX `idx_amount` (`amount`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ANNOUNCEMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `announcements` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `content` TEXT NOT NULL,
    `type` ENUM('info', 'success', 'warning', 'error', 'update') DEFAULT 'info',
    `priority` ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    `published_at` DATETIME,
    `expires_at` DATETIME,
    `created_by` INT(11) UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_type` (`type`),
    INDEX `idx_priority` (`priority`),
    INDEX `idx_published_at` (`published_at`),
    INDEX `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- PAYMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT(11) UNSIGNED,
    `investment_id` INT(11) UNSIGNED,
    `user_id` INT(11) UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `currency` VARCHAR(3) DEFAULT 'USD',
    `payment_method` ENUM('paypal', 'orange_money', 'mtn_mobile', 'card', 'bank_transfer') NOT NULL,
    `status` ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    `transaction_id` VARCHAR(100) UNIQUE,
    `gateway_response` TEXT,
    `error_message` TEXT,
    `processed_at` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`investment_id`) REFERENCES `investments`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_order_id` (`order_id`),
    INDEX `idx_investment_id` (`investment_id`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_transaction_id` (`transaction_id`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SESSIONS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(255) UNIQUE NOT NULL,
    `user_id` INT(11) UNSIGNED,
    `ip_address` VARCHAR(45),
    `user_agent` TEXT,
    `payload` TEXT NOT NULL,
    `last_activity` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_session_id` (`session_id`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- LOGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `logs` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT(11) UNSIGNED,
    `action` VARCHAR(100) NOT NULL,
    `table_name` VARCHAR(50),
    `record_id` INT(11),
    `old_values` JSON,
    `new_values` JSON,
    `ip_address` VARCHAR(45),
    `user_agent` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_action` (`action`),
    INDEX `idx_table_name` (`table_name`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SETTINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) UNIQUE NOT NULL,
    `setting_value` TEXT,
    `setting_type` ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    `description` VARCHAR(255),
    `is_public` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_setting_key` (`setting_key`),
    INDEX `idx_is_public` (`is_public`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DEFAULT DATA
-- =====================================================

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `first_name`, `last_name`, `role`, `email_verified`, `status`) VALUES
('admin', 'admin@azouko.tech', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 'admin', TRUE, 'active');

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('site_name', 'Azouko Tech', 'string', 'Website name', TRUE),
('site_description', 'Innovative Technology Solutions from Cameroon', 'string', 'Website description', TRUE),
('investment_goal', '150000', 'number', 'Investment goal amount in USD', TRUE),
('currency', 'USD', 'string', 'Default currency', TRUE),
('language', 'en', 'string', 'Default language', TRUE),
('maintenance_mode', 'false', 'boolean', 'Maintenance mode status', FALSE),
('email_notifications', 'true', 'boolean', 'Enable email notifications', FALSE);

-- Insert sample products
INSERT INTO `products` (`name`, `slug`, `description`, `category`, `price`, `stock_quantity`, `status`, `featured`) VALUES
('Drone X1 Pro', 'drone-x1-pro', 'Advanced drone with 4K camera and GPS navigation', 'drones', 299.99, 15, 'active', TRUE),
('Arduino Starter Kit', 'arduino-starter-kit', 'Complete Arduino learning kit with sensors and components', 'arduino', 49.99, 25, 'active', TRUE),
('Smart LED Controller', 'smart-led-controller', 'WiFi-enabled LED controller for home automation', 'electronics', 29.99, 30, 'active', FALSE);

-- Insert sample announcements
INSERT INTO `announcements` (`title`, `content`, `type`, `priority`, `status`, `published_at`, `created_by`) VALUES
('Welcome to Azouko Tech!', 'We are excited to launch our new platform for innovative technology solutions.', 'info', 'normal', 'published', NOW(), 1),
('New Drone Models Available', 'Check out our latest drone collection with advanced features.', 'success', 'normal', 'published', NOW(), 1);

-- =====================================================
-- CREATE VIEWS
-- =====================================================

-- Investment Summary View
CREATE VIEW `investment_summary` AS
SELECT 
    COUNT(*) as total_investments,
    SUM(CASE WHEN status = 'confirmed' THEN amount ELSE 0 END) as total_confirmed,
    SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as total_pending,
    AVG(amount) as average_amount,
    MAX(amount) as largest_investment,
    MIN(amount) as smallest_investment
FROM investments;

-- Order Summary View
CREATE VIEW `order_summary` AS
SELECT 
    COUNT(*) as total_orders,
    SUM(CASE WHEN status = 'delivered' THEN final_amount ELSE 0 END) as total_revenue,
    AVG(final_amount) as average_order_value,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
    COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing_orders
FROM orders;

-- =====================================================
-- CREATE STORED PROCEDURES
-- =====================================================

DELIMITER //

-- Procedure to update product stock
CREATE PROCEDURE `UpdateProductStock`(
    IN p_product_id INT,
    IN p_quantity INT,
    IN p_operation ENUM('add', 'subtract')
)
BEGIN
    DECLARE current_stock INT;
    
    SELECT stock_quantity INTO current_stock 
    FROM products WHERE id = p_product_id;
    
    IF p_operation = 'add' THEN
        UPDATE products 
        SET stock_quantity = current_stock + p_quantity 
        WHERE id = p_product_id;
    ELSE
        UPDATE products 
        SET stock_quantity = GREATEST(0, current_stock - p_quantity) 
        WHERE id = p_product_id;
    END IF;
END //

-- Procedure to calculate investment progress
CREATE PROCEDURE `CalculateInvestmentProgress`(
    OUT p_total_raised DECIMAL(12,2),
    OUT p_goal_progress DECIMAL(5,2)
)
BEGIN
    DECLARE goal_amount DECIMAL(12,2);
    
    SELECT CAST(setting_value AS DECIMAL(12,2)) INTO goal_amount
    FROM settings WHERE setting_key = 'investment_goal';
    
    SELECT 
        COALESCE(SUM(amount), 0) INTO p_total_raised
    FROM investments 
    WHERE status = 'confirmed';
    
    SET p_goal_progress = (p_total_raised / goal_amount) * 100;
END //

DELIMITER ;

-- =====================================================
-- CREATE TRIGGERS
-- =====================================================

-- Trigger to log user changes
DELIMITER //
CREATE TRIGGER `log_user_changes` 
AFTER UPDATE ON `users`
FOR EACH ROW
BEGIN
    INSERT INTO logs (user_id, action, table_name, record_id, old_values, new_values)
    VALUES (
        NEW.id,
        'UPDATE',
        'users',
        NEW.id,
        JSON_OBJECT(
            'username', OLD.username,
            'email', OLD.email,
            'role', OLD.role,
            'status', OLD.status
        ),
        JSON_OBJECT(
            'username', NEW.username,
            'email', NEW.email,
            'role', NEW.role,
            'status', NEW.status
        )
    );
END //
DELIMITER ;

-- Trigger to update order total when items change
DELIMITER //
CREATE TRIGGER `update_order_total` 
AFTER INSERT ON `order_items`
FOR EACH ROW
BEGIN
    UPDATE orders 
    SET total_amount = (
        SELECT SUM(total_price) 
        FROM order_items 
        WHERE order_id = NEW.order_id
    ),
    final_amount = total_amount + tax_amount + shipping_amount - discount_amount
    WHERE id = NEW.order_id;
END //
DELIMITER ;

-- =====================================================
-- CREATE INDEXES FOR PERFORMANCE
-- =====================================================

-- Composite indexes for common queries
CREATE INDEX `idx_orders_user_status` ON `orders` (`user_id`, `status`);
CREATE INDEX `idx_orders_payment_status` ON `orders` (`payment_status`, `status`);
CREATE INDEX `idx_investments_status_type` ON `investments` (`status`, `type`);
CREATE INDEX `idx_products_category_status` ON `products` (`category`, `status`);
CREATE INDEX `idx_users_role_status` ON `users` (`role`, `status`);

-- Full-text search indexes
CREATE FULLTEXT INDEX `idx_products_search` ON `products` (`name`, `description`, `meta_keywords`);
CREATE FULLTEXT INDEX `idx_announcements_search` ON `announcements` (`title`, `content`);

-- =====================================================
-- GRANT PERMISSIONS (if needed)
-- =====================================================
-- GRANT ALL PRIVILEGES ON azouko_tech.* TO 'azouko_user'@'localhost';
-- FLUSH PRIVILEGES;

-- =====================================================
-- END OF SCHEMA
-- ===================================================== 