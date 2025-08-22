<?php
/**
 * Investment Model
 * Handles all investment-related database operations
 */

class Investment {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create a new investment
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO investments (investor_name, investor_email, investor_phone, investor_company, 
                                            amount, currency, type, payment_method, notes) 
                    VALUES (:investor_name, :investor_email, :investor_phone, :investor_company, 
                           :amount, :currency, :type, :payment_method, :notes)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':investor_name', $data['investor_name']);
            $stmt->bindParam(':investor_email', $data['investor_email'] ?? null);
            $stmt->bindParam(':investor_phone', $data['investor_phone'] ?? null);
            $stmt->bindParam(':investor_company', $data['investor_company'] ?? null);
            $stmt->bindParam(':amount', $data['amount']);
            $stmt->bindParam(':currency', $data['currency'] ?? 'USD');
            $stmt->bindParam(':type', $data['type']);
            $stmt->bindParam(':payment_method', $data['payment_method']);
            $stmt->bindParam(':notes', $data['notes'] ?? null);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Investment creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get investment by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT * FROM investments WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Investment retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all investments with pagination
     */
    public function getAll($limit = 50, $offset = 0, $status = null, $type = null) {
        try {
            $where = "";
            $params = [];
            
            if ($status) {
                $where .= " WHERE status = :status";
                $params[':status'] = $status;
            }
            
            if ($type) {
                $where .= $where ? " AND type = :type" : " WHERE type = :type";
                $params[':type'] = $type;
            }
            
            $sql = "SELECT * FROM investments $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Investments retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update investment status
     */
    public function updateStatus($id, $status, $approvedBy = null) {
        try {
            $sql = "UPDATE investments SET 
                    status = :status, 
                    approved_by = :approved_by, 
                    approved_at = NOW(),
                    updated_at = CURRENT_TIMESTAMP 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':approved_by', $approvedBy);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Investment status update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get investment statistics
     */
    public function getStatistics() {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_investments,
                        SUM(CASE WHEN status = 'confirmed' THEN amount ELSE 0 END) as total_confirmed,
                        SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as total_pending,
                        AVG(amount) as average_amount,
                        MAX(amount) as largest_investment,
                        MIN(amount) as smallest_investment
                    FROM investments";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Investment statistics error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get investment progress towards goal
     */
    public function getProgress() {
        try {
            // Get investment goal from settings
            $sql = "SELECT setting_value FROM settings WHERE setting_key = 'investment_goal'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $goal = $stmt->fetchColumn() ?: 150000; // Default goal
            
            // Get confirmed investments total
            $sql2 = "SELECT COALESCE(SUM(amount), 0) FROM investments WHERE status = 'confirmed'";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute();
            $raised = $stmt2->fetchColumn();
            
            $progress = ($raised / $goal) * 100;
            
            return [
                'goal' => $goal,
                'raised' => $raised,
                'progress' => round($progress, 2),
                'remaining' => $goal - $raised
            ];
        } catch (PDOException $e) {
            error_log("Investment progress error: " . $e->getMessage());
            return false;
        }
    }
}
?> 