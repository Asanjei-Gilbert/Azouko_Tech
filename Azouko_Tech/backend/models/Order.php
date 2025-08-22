<?php
/**
 * Order Model
 * Handles all order-related database operations
 */

class Order {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create a new order
     */
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            // Generate unique order number
            $orderNumber = $this->generateOrderNumber();
            
            $sql = "INSERT INTO orders (order_number, user_id, total_amount, tax_amount, shipping_amount, 
                                      discount_amount, final_amount, currency, payment_method, shipping_address, 
                                      billing_address, shipping_city, shipping_country, shipping_phone, notes) 
                    VALUES (:order_number, :user_id, :total_amount, :tax_amount, :shipping_amount, 
                           :discount_amount, :final_amount, :currency, :payment_method, :shipping_address, 
                           :billing_address, :shipping_city, :shipping_country, :shipping_phone, :notes)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':order_number', $orderNumber);
            $stmt->bindParam(':user_id', $data['user_id']);
            $stmt->bindParam(':total_amount', $data['total_amount']);
            $stmt->bindParam(':tax_amount', $data['tax_amount'] ?? 0.00);
            $stmt->bindParam(':shipping_amount', $data['shipping_amount'] ?? 0.00);
            $stmt->bindParam(':discount_amount', $data['discount_amount'] ?? 0.00);
            $stmt->bindParam(':final_amount', $data['final_amount']);
            $stmt->bindParam(':currency', $data['currency'] ?? 'USD');
            $stmt->bindParam(':payment_method', $data['payment_method']);
            $stmt->bindParam(':shipping_address', $data['shipping_address']);
            $stmt->bindParam(':billing_address', $data['billing_address'] ?? $data['shipping_address']);
            $stmt->bindParam(':shipping_city', $data['shipping_city']);
            $stmt->bindParam(':shipping_country', $data['shipping_country'] ?? 'Cameroon');
            $stmt->bindParam(':shipping_phone', $data['shipping_phone']);
            $stmt->bindParam(':notes', $data['notes'] ?? null);
            
            $stmt->execute();
            $orderId = $this->db->lastInsertId();
            
            // Insert order items
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $this->addOrderItem($orderId, $item);
                }
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Order creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Add order item
     */
    private function addOrderItem($orderId, $item) {
        try {
            $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_sku, quantity, unit_price, total_price) 
                    VALUES (:order_id, :product_id, :product_name, :product_sku, :quantity, :unit_price, :total_price)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':order_id', $orderId);
            $stmt->bindParam(':product_id', $item['product_id']);
            $stmt->bindParam(':product_name', $item['product_name']);
            $stmt->bindParam(':product_sku', $item['product_sku'] ?? null);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':unit_price', $item['unit_price']);
            $stmt->bindParam(':total_price', $item['total_price']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Order item creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate unique order number
     */
    private function generateOrderNumber() {
        $prefix = 'AZT';
        $timestamp = date('YmdHis');
        $random = strtoupper(substr(md5(uniqid()), 0, 4));
        return $prefix . $timestamp . $random;
    }
    
    /**
     * Get order by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT o.*, u.username, u.email, u.first_name, u.last_name 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    WHERE o.id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order) {
                $order['items'] = $this->getOrderItems($id);
            }
            
            return $order;
        } catch (PDOException $e) {
            error_log("Order retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get order by order number
     */
    public function getByOrderNumber($orderNumber) {
        try {
            $sql = "SELECT o.*, u.username, u.email, u.first_name, u.last_name 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    WHERE o.order_number = :order_number";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':order_number', $orderNumber);
            $stmt->execute();
            
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order) {
                $order['items'] = $this->getOrderItems($order['id']);
            }
            
            return $order;
        } catch (PDOException $e) {
            error_log("Order retrieval by number error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get order items
     */
    private function getOrderItems($orderId) {
        try {
            $sql = "SELECT oi.*, p.name as product_name, p.slug 
                    FROM order_items oi 
                    JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = :order_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':order_id', $orderId);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Order items retrieval error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get user orders
     */
    public function getUserOrders($userId, $limit = 20, $offset = 0) {
        try {
            $sql = "SELECT o.*, COUNT(oi.id) as item_count 
                    FROM orders o 
                    LEFT JOIN order_items oi ON o.id = oi.order_id 
                    WHERE o.user_id = :user_id 
                    GROUP BY o.id 
                    ORDER BY o.created_at DESC 
                    LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("User orders retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all orders (for admin)
     */
    public function getAll($limit = 50, $offset = 0, $status = null) {
        try {
            $where = "";
            $params = [];
            
            if ($status) {
                $where = "WHERE o.status = :status";
                $params[':status'] = $status;
            }
            
            $sql = "SELECT o.*, u.username, u.email, u.first_name, u.last_name, COUNT(oi.id) as item_count 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    LEFT JOIN order_items oi ON o.id = oi.order_id 
                    $where
                    GROUP BY o.id 
                    ORDER BY o.created_at DESC 
                    LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Orders retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update order status
     */
    public function updateStatus($id, $status, $trackingNumber = null, $estimatedDelivery = null) {
        try {
            $sql = "UPDATE orders SET 
                    status = :status, 
                    tracking_number = :tracking_number, 
                    estimated_delivery = :estimated_delivery,
                    updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':tracking_number', $trackingNumber);
            $stmt->bindParam(':estimated_delivery', $estimatedDelivery);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Order status update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update payment status
     */
    public function updatePaymentStatus($id, $paymentStatus, $transactionId = null) {
        try {
            $sql = "UPDATE orders SET 
                    payment_status = :payment_status, 
                    payment_transaction_id = :transaction_id,
                    updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':payment_status', $paymentStatus);
            $stmt->bindParam(':transaction_id', $transactionId);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Payment status update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cancel order
     */
    public function cancel($id, $reason = null) {
        try {
            $this->db->beginTransaction();
            
            // Update order status
            $sql = "UPDATE orders SET 
                    status = 'cancelled', 
                    notes = CONCAT(COALESCE(notes, ''), ' | Cancelled: ', :reason),
                    updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':reason', $reason ?? 'No reason provided');
            $stmt->execute();
            
            // Restore product stock
            $orderItems = $this->getOrderItems($id);
            foreach ($orderItems as $item) {
                $this->restoreProductStock($item['product_id'], $item['quantity']);
            }
            
            $this->db->commit();
            return true;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Order cancellation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Restore product stock when order is cancelled
     */
    private function restoreProductStock($productId, $quantity) {
        try {
            $sql = "UPDATE products SET stock_quantity = stock_quantity + :quantity WHERE id = :product_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':product_id', $productId);
            $stmt->bindParam(':quantity', $quantity);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Stock restoration error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Count orders by status
     */
    public function countByStatus($status = null) {
        try {
            if ($status) {
                $sql = "SELECT COUNT(*) FROM orders WHERE status = :status";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':status', $status);
            } else {
                $sql = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
                $stmt = $this->db->prepare($sql);
            }
            
            $stmt->execute();
            
            if ($status) {
                return $stmt->fetchColumn();
            } else {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            error_log("Order count error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get order statistics
     */
    public function getStatistics() {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_orders,
                        SUM(CASE WHEN status = 'delivered' THEN final_amount ELSE 0 END) as total_revenue,
                        AVG(final_amount) as average_order_value,
                        COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
                        COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing_orders,
                        COUNT(CASE WHEN status = 'shipped' THEN 1 END) as shipped_orders,
                        COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_orders
                    FROM orders";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Order statistics error: " . $e->getMessage());
            return false;
        }
    }
}
?> 