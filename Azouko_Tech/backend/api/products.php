<?php
/**
 * Products API Endpoint
 * Handles product-related requests
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $product = new Product($db->getConnection());
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            handleGetRequest($product);
            break;
            
        case 'POST':
            handlePostRequest($product);
            break;
            
        case 'PUT':
            handlePutRequest($product);
            break;
            
        case 'DELETE':
            handleDeleteRequest($product);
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
function handleGetRequest($product) {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'featured':
            $limit = (int)($_GET['limit'] ?? 6);
            $result = $product->getFeatured($limit);
            break;
            
        case 'search':
            $query = $_GET['q'] ?? '';
            $limit = (int)($_GET['limit'] ?? 20);
            $offset = (int)($_GET['offset'] ?? 0);
            $result = $product->search($query, $limit, $offset);
            break;
            
        case 'categories':
            $result = $product->getCategories();
            break;
            
        case 'count':
            $category = $_GET['category'] ?? null;
            $result = $product->countByCategory($category);
            break;
            
        default:
            // Get product by ID or slug
            if (isset($_GET['id'])) {
                $result = $product->getById($_GET['id']);
            } elseif (isset($_GET['slug'])) {
                $result = $product->getBySlug($_GET['slug']);
            } else {
                // Get all products with pagination
                $limit = (int)($_GET['limit'] ?? 20);
                $offset = (int)($_GET['offset'] ?? 0);
                $category = $_GET['category'] ?? null;
                $featured = $_GET['featured'] ?? null;
                
                if ($featured !== null) {
                    $featured = filter_var($featured, FILTER_VALIDATE_BOOLEAN);
                }
                
                $result = $product->getAll($limit, $offset, $category, $featured);
            }
    }
    
    if ($result === false) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to retrieve products'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
    }
}

/**
 * Handle POST requests (create new product)
 */
function handlePostRequest($product) {
    // Check if user is admin (you should implement proper authentication)
    // For now, we'll allow creation without authentication
    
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
    $required = ['name', 'description', 'category', 'price'];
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
    
    // Generate slug if not provided
    if (empty($input['slug'])) {
        $input['slug'] = generateSlug($input['name']);
    }
    
    // Create product
    if ($product->create($input)) {
        echo json_encode([
            'success' => true,
            'message' => 'Product created successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create product'
        ]);
    }
}

/**
 * Handle PUT requests (update product)
 */
function handlePutRequest($product) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Product ID is required'
        ]);
        return;
    }
    
    // Update product
    if ($product->update($input['id'], $input)) {
        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update product'
        ]);
    }
}

/**
 * Handle DELETE requests
 */
function handleDeleteRequest($product) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Product ID is required'
        ]);
        return;
    }
    
    // Delete product (soft delete)
    if ($product->delete($input['id'])) {
        echo json_encode([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete product'
        ]);
    }
}

/**
 * Generate URL-friendly slug from product name
 */
function generateSlug($name) {
    // Convert to lowercase
    $slug = strtolower($name);
    
    // Replace spaces and special characters with hyphens
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    
    // Remove leading/trailing hyphens
    $slug = trim($slug, '-');
    
    return $slug;
}
?> 