<?php
/**
 * Authentication Middleware
 * Protects routes and redirects unauthorized users
 */

session_start();

class AuthMiddleware {
    
    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Check if user has admin role
     */
    public static function isAdmin() {
        return self::isAuthenticated() && 
               isset($_SESSION['role']) && 
               $_SESSION['role'] === 'admin';
    }
    
    /**
     * Check if user has specific role
     */
    public static function hasRole($role) {
        return self::isAuthenticated() && 
               isset($_SESSION['role']) && 
               $_SESSION['role'] === $role;
    }
    
    /**
     * Require authentication for route access
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            if (self::isAPIRequest()) {
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Authentication required',
                    'redirect' => '/pages/auth.html'
                ]);
                exit();
            } else {
                header('Location: /pages/auth.html');
                exit();
            }
        }
    }
    
    /**
     * Require admin role for route access
     */
    public static function requireAdmin() {
        self::requireAuth();
        
        if (!self::isAdmin()) {
            if (self::isAPIRequest()) {
                http_response_code(403);
                echo json_encode([
                    'success' => false,
                    'message' => 'Admin access required',
                    'redirect' => '/pages/dashboard.html'
                ]);
                exit();
            } else {
                header('Location: /pages/dashboard.html');
                exit();
            }
        }
    }
    
    /**
     * Check if request is API call
     */
    private static function isAPIRequest() {
        return isset($_SERVER['HTTP_ACCEPT']) && 
               strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
    }
    
    /**
     * Get current user ID
     */
    public static function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user role
     */
    public static function getCurrentUserRole() {
        return $_SESSION['role'] ?? null;
    }
    
    /**
     * Get current user data
     */
    public static function getCurrentUser() {
        if (!self::isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'role' => $_SESSION['role'] ?? '',
            'email' => $_SESSION['email'] ?? ''
        ];
    }
    
    /**
     * Validate session and refresh if needed
     */
    public static function validateSession() {
        if (!self::isAuthenticated()) {
            return false;
        }
        
        // Check if session is expired (24 hours)
        $sessionTimeout = 24 * 60 * 60; // 24 hours in seconds
        if (isset($_SESSION['login_time']) && 
            (time() - $_SESSION['login_time']) > $sessionTimeout) {
            self::logout();
            return false;
        }
        
        // Refresh session timeout
        $_SESSION['login_time'] = time();
        return true;
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        // Clear session data
        session_unset();
        session_destroy();
        
        // Clear session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
    }
    
    /**
     * Set user session
     */
    public static function setUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login_time'] = time();
    }
    
    /**
     * Check CSRF token
     */
    public static function validateCSRF($token) {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
}

// Auto-include this middleware for protected routes
if (basename($_SERVER['PHP_SELF']) === 'dashboard.html' || 
    basename($_SERVER['PHP_SELF']) === 'admin.html') {
    
    // Check if user is authenticated
    if (!AuthMiddleware::isAuthenticated()) {
        header('Location: /pages/auth.html');
        exit();
    }
    
    // For admin page, check if user has admin role
    if (basename($_SERVER['PHP_SELF']) === 'admin.html') {
        if (!AuthMiddleware::isAdmin()) {
            header('Location: /pages/dashboard.html');
            exit();
        }
    }
}
?> 