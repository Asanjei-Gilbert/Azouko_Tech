<?php
/**
 * Authentication API Endpoint
 * Handles user login and registration
 */

// Start output buffering to prevent any unexpected output
ob_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit();
}

require_once __DIR__ . '/../controllers/AuthController.php';

try {
    $auth = new AuthController();
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'register':
            $result = handleRegistration($auth, $input);
            break;
            
        case 'login':
            $result = handleLogin($auth, $input);
            break;
            
        case 'logout':
            $result = handleLogout($auth);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

// Flush the output buffer and end it
ob_end_flush();

/**
 * Handle user registration
 */
function handleRegistration($auth, $input) {
    // Validate required fields
    $required = ['username', 'email', 'password', 'first_name', 'last_name'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            return [
                'success' => false,
                'message' => ucfirst($field) . ' is required'
            ];
        }
    }
    
    // Call registration method
    return $auth->register($input);
}

/**
 * Handle user login
 */
function handleLogin($auth, $input) {
    // Validate required fields
    if (empty($input['username']) || empty($input['password'])) {
        return [
            'success' => false,
            'message' => 'Username and password are required'
        ];
    }
    
    // Call login method
    return $auth->login($input['username'], $input['password']);
}

/**
 * Handle user logout
 */
function handleLogout($auth) {
    return $auth->logout();
}
?> 