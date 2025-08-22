<?php
/**
 * Orders API Endpoint
 * Handles order-related requests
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

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $order = new Order($db->getConnection());
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            handleGetRequest($order);
            break;
            
        case 'POST':
            handlePostRequest($order);
            break;
            
        case 'PUT':
            handlePutRequest($order);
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
function handleGetRequest($order) {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'user_orders':
            $userId = $_GET['user_id'] ?? null;
            if (!$userId) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'User ID is required'
                ]);
                return;
            }
            
            $limit = (int)($_GET['limit'] ?? 20);
            $offset = (int)($_GET['offset'] ?? 0);
            $result = $order->getUserOrders($userId, $limit, $offset);
            break;
            
        case 'statistics':
            $result = $order->getStatistics();
            break;
            
        case 'count':
            $status = $_GET['status'] ?? null;
            $result = $order->countByStatus($status);
            break;
            
        default:
            // Get order by ID or order number
            if (isset($_GET['id'])) {
                $result = $order->getById($_GET['id']);
            } elseif (isset($_GET['order_number'])) {
                $result = $order->getByOrderNumber($_GET['order_number']);
            } else {
                // Get all orders with pagination
                $limit = (int)($_GET['limit'] ?? 50);
                $offset = (int)($_GET['offset'] ?? 0);
                $status = $_GET['status'] ?? null;
                $result = $order->getAll($limit, $offset, $status);
            }
    }
    
    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to retrieve orders'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
    }
}

/**
 * Handle POST requests (create new order)
 */
function handlePostRequest($order) {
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
    $required = ['user_id', 'items', 'shipping_address', 'payment_method'];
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
    
    // Calculate totals
    $totalAmount = 0;
    foreach ($input['items'] as $item) {
        $totalAmount += $item['quantity'] * $item['unit_price'];
    }
    
    $input['total_amount'] = $totalAmount;
    $input['final_amount'] = $totalAmount + ($input['tax_amount'] ?? 0) + ($input['shipping_amount'] ?? 0) - ($input['discount_amount'] ?? 0);
    
    // Create order
    $orderId = $order->create($input);
    if ($orderId) {
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $orderId
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create order'
        ]);
    }
}

/**
 * Handle PUT requests (update order)
 */
function handlePutRequest($order) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Order ID is required'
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
            
            $result = $order->updateStatus(
                $input['id'], 
                $input['status'], 
                $input['tracking_number'] ?? null,
                $input['estimated_delivery'] ?? null
            );
            break;
            
        case 'update_payment':
            if (empty($input['payment_status'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Payment status is required'
                ]);
                return;
            }
            
            $result = $order->updatePaymentStatus(
                $input['id'], 
                $input['payment_status'], 
                $input['transaction_id'] ?? null
            );
            break;
            
        case 'cancel':
            $result = $order->cancel($input['id'], $input['reason'] ?? null);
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
            'message' => 'Order updated successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update order'
        ]);
    }
}
?> 