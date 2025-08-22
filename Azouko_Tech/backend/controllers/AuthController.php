<?php
/**
 * Authentication Controller
 * Handles user authentication, registration, and session management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/database.php';

class AuthController {
    private $user;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->user = new User($this->db->getConnection());
    }
    
    /**
     * User registration
     */
    public function register($data) {
        try {
            // Validate input data
            $validation = $this->validateRegistrationData($data);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message']
                ];
            }
            
            // Check if user already exists
            if ($this->user->getByEmail($data['email'])) {
                return [
                    'success' => false,
                    'message' => 'Email already registered'
                ];
            }
            
            if ($this->user->getByUsername($data['username'])) {
                return [
                    'success' => false,
                    'message' => 'Username already taken'
                ];
            }
            
            // Hash password
            $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Prepare user data
            $userData = [
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => $passwordHash,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? 'Cameroon'
            ];
            
            // Create user
            if ($this->user->create($userData)) {
                return [
                    'success' => true,
                    'message' => 'Registration successful',
                    'user_id' => $this->db->getConnection()->lastInsertId()
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Registration failed'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during registration'
            ];
        }
    }
    
    /**
     * User login
     */
    public function login($username, $password) {
        try {
            // Get user by username
            $user = $this->user->getByUsername($username);
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid username or password'
                ];
            }
            
            // Check if user is active
            if ($user['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Account is not active'
                ];
            }
            
            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Update last login
            $this->user->updateLastLogin($user['id']);
            
            // Start session
            $this->startSession($user);
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'role' => $user['role']
                ]
            ];
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during login'
            ];
        }
    }
    
    /**
     * User logout
     */
    public function logout() {
        try {
            // Destroy session
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }
            
            return [
                'success' => true,
                'message' => 'Logout successful'
            ];
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during logout'
            ];
        }
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Get current user
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->user->getById($_SESSION['user_id']);
    }
    
    /**
     * Check if user has admin role
     */
    public function isAdmin() {
        $user = $this->getCurrentUser();
        return $user && $user['role'] === 'admin';
    }
    
    /**
     * Start user session
     */
    private function startSession($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();
    }
    
    /**
     * Validate registration data
     */
    private function validateRegistrationData($data) {
        // Required fields
        $required = ['username', 'email', 'password', 'first_name', 'last_name'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return [
                    'valid' => false,
                    'message' => ucfirst($field) . ' is required'
                ];
            }
        }
        
        // Username validation
        if (strlen($data['username']) < 3 || strlen($data['username']) > 20) {
            return [
                'valid' => false,
                'message' => 'Username must be between 3 and 20 characters'
            ];
        }
        
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            return [
                'valid' => false,
                'message' => 'Username can only contain letters, numbers, and underscores'
            ];
        }
        
        // Email validation
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return [
                'valid' => false,
                'message' => 'Invalid email format'
            ];
        }
        
        // Password validation
        if (strlen($data['password']) < 6) {
            return [
                'valid' => false,
                'message' => 'Password must be at least 6 characters long'
            ];
        }
        
        // Name validation
        if (strlen($data['first_name']) < 2 || strlen($data['last_name']) < 2) {
            return [
                'valid' => false,
                'message' => 'First and last names must be at least 2 characters long'
            ];
        }
        
        return ['valid' => true];
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Get user
            $user = $this->user->getById($userId);
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found'
                ];
            }
            
            // Verify current password
            if (!password_verify($currentPassword, $user['password_hash'])) {
                return [
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ];
            }
            
            // Validate new password
            if (strlen($newPassword) < 6) {
                return [
                    'success' => false,
                    'message' => 'New password must be at least 6 characters long'
                ];
            }
            
            // Hash new password
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password
            if ($this->user->updatePassword($userId, $newPasswordHash)) {
                return [
                    'success' => true,
                    'message' => 'Password updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update password'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while changing password'
            ];
        }
    }
    
    /**
     * Reset password request
     */
    public function requestPasswordReset($email) {
        try {
            // Get user by email
            $user = $this->user->getByEmail($email);
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'If the email exists, a reset link will be sent'
                ];
            }
            
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Update user with reset token
            $sql = "UPDATE users SET 
                    password_reset_token = :token, 
                    password_reset_expires = :expires 
                    WHERE id = :id";
            
            $stmt = $this->db->getConnection()->prepare($sql);
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expires', $expires);
            $stmt->bindParam(':id', $user['id']);
            
            if ($stmt->execute()) {
                // TODO: Send email with reset link
                return [
                    'success' => true,
                    'message' => 'If the email exists, a reset link will be sent'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to process reset request'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Password reset request error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while processing the request'
            ];
        }
    }
}
?> 