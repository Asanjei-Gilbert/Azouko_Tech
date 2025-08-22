<?php
/**
 * User Model
 * Handles all user-related database operations
 */

class User {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create a new user
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO users (username, email, password_hash, first_name, last_name, phone, address, city, country) 
                    VALUES (:username, :email, :password_hash, :first_name, :last_name, :phone, :address, :city, :country)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':username', $data['username']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':password_hash', $data['password_hash']);
            $stmt->bindParam(':first_name', $data['first_name']);
            $stmt->bindParam(':last_name', $data['last_name']);
            $stmt->bindParam(':phone', $data['phone'] ?? null);
            $stmt->bindParam(':address', $data['address'] ?? null);
            $stmt->bindParam(':city', $data['city'] ?? null);
            $stmt->bindParam(':country', $data['country'] ?? 'Cameroon');
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("User creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT id, username, email, first_name, last_name, phone, address, city, country, 
                           profile_image, role, status, email_verified, last_login, created_at 
                    FROM users WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("User retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by email
     */
    public function getByEmail($email) {
        try {
            $sql = "SELECT * FROM users WHERE email = :email";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("User retrieval by email error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by username
     */
    public function getByUsername($username) {
        try {
            $sql = "SELECT * FROM users WHERE username = :username";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("User retrieval by username error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE users SET 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    phone = :phone, 
                    address = :address, 
                    city = :city, 
                    country = :country,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':first_name', $data['first_name']);
            $stmt->bindParam(':last_name', $data['last_name']);
            $stmt->bindParam(':phone', $data['phone'] ?? null);
            $stmt->bindParam(':address', $data['address'] ?? null);
            $stmt->bindParam(':city', $data['city'] ?? null);
            $stmt->bindParam(':country', $data['country'] ?? 'Cameroon');
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("User update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user password
     */
    public function updatePassword($id, $password_hash) {
        try {
            $sql = "UPDATE users SET password_hash = :password_hash, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':password_hash', $password_hash);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Password update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login
     */
    public function updateLastLogin($id) {
        try {
            $sql = "UPDATE users SET last_login = NOW() WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Last login update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verify email
     */
    public function verifyEmail($id) {
        try {
            $sql = "UPDATE users SET email_verified = TRUE, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Email verification error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all users (for admin)
     */
    public function getAll($limit = 50, $offset = 0) {
        try {
            $sql = "SELECT id, username, email, first_name, last_name, role, status, created_at 
                    FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Users retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Count total users
     */
    public function count() {
        try {
            $sql = "SELECT COUNT(*) FROM users";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("User count error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Delete user (soft delete - set status to banned)
     */
    public function delete($id) {
        try {
            $sql = "UPDATE users SET status = 'banned', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("User deletion error: " . $e->getMessage());
            return false;
        }
    }
}
?> 