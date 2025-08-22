<?php
/**
 * Investments API Endpoint
 * Handles investment-related requests
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../models/Investment.php';
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $investment = new Investment($db->getConnection());
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            handleGetRequest($investment);
            break;
            
        case 'POST':
            handlePostRequest($investment);
            break;
            
        case 'PUT':
            handlePutRequest($investment);
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

/**
 * Handle GET requests
 */
function handleGetRequest($investment) {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'statistics':
            $result = $investment->getStatistics();
            break;
            
        case 'progress':
            $result = $investment->getProgress();
            break;
            
        case 'recent':
            $limit = (int)($_GET['limit'] ?? 10);
            $result = $investment->getRecent($limit);
            break;
            
        case 'by_type':
            $type = $_GET['type'] ?? null;
            if (!$type) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Investment type is required'
                ]);
                return;
            }
            
            $limit = (int)($_GET['limit'] ?? 20);
            $offset = (int)($_GET['offset'] ?? 0);
            $result = $investment->getByType($type, $limit, $offset);
            break;
            
        case 'count':
            $status = $_GET['status'] ?? null;
            $result = $investment->countByStatus($status);
            break;
            
        default:
            // Get investment by ID
            if (isset($_GET['id'])) {
                $result = $investment->getById($_GET['id']);
            } else {
                // Get all investments with pagination
                $limit = (int)($_GET['limit'] ?? 50);
                $offset = (int)($_GET['offset'] ?? 0);
                $status = $_GET['status'] ?? null;
                $type = $_GET['type'] ?? null;
                $result = $investment->getAll($limit, $offset, $status, $type);
            }
    }
    
    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to retrieve investments'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
    }
}

/**
 * Handle POST requests (create new investment)
 */
function handlePostRequest($investment) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON input'
        ]);
        return;
    }
    
    // Validate required fields
    $required = ['investor_name', 'amount', 'type', 'payment_method'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => ucfirst($field) . ' is required'
            ]);
            return;
        }
    }
    
    // Validate amount
    if (!is_numeric($input['amount']) || $input['amount'] <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Amount must be a positive number'
        ]);
        return;
    }
    
    // Validate type
    $validTypes = ['investment', 'donation', 'sponsorship', 'partnership'];
    if (!in_array($input['type'], $validTypes)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid investment type'
        ]);
        return;
    }
    
    // Validate payment method
    $validPaymentMethods = ['paypal', 'orange_money', 'mtn_mobile', 'bank_transfer', 'card'];
    if (!in_array($input['payment_method'], $validPaymentMethods)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid payment method'
        ]);
        return;
    }
    
    // Create investment
    if ($investment->create($input)) {
        echo json_encode([
            'success' => true,
            'message' => 'Investment created successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create investment'
        ]);
    }
}

/**
 * Handle PUT requests (update investment)
 */
function handlePutRequest($investment) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Investment ID is required'
        ]);
        return;
    }
    
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'update_status':
            if (empty($input['status'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Status is required'
                ]);
                return;
            }
            
            $validStatuses = ['pending', 'confirmed', 'rejected', 'cancelled'];
            if (!in_array($input['status'], $validStatuses)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid status'
                ]);
                return;
            }
            
            $result = $investment->updateStatus(
                $input['id'], 
                $input['status'], 
                $input['approved_by'] ?? null
            );
            break;
            
        case 'update_transaction':
            if (empty($input['transaction_id'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Transaction ID is required'
                ]);
                return;
            }
            
            $result = $investment->updateTransactionId($input['id'], $input['transaction_id']);
            break;
            
        case 'mark_receipt_sent':
            $result = $investment->markReceiptSent($input['id']);
            break;
            
        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
            return;
    }
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Investment updated successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update investment'
        ]);
    }
}
?> 