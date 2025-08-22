<?php
/**
 * Admin Dashboard API Endpoint
 * Provides real-time statistics and data for the admin dashboard
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            handleGetRequest($pdo);
            break;
        case 'POST':
            handlePostRequest($pdo);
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
 * Handle GET requests for dashboard data
 */
function handleGetRequest($pdo) {
    $action = $_GET['action'] ?? 'overview';

    switch ($action) {
        case 'overview':
            getDashboardOverview($pdo);
            break;
        case 'orders':
            getOrdersData($pdo);
            break;
        case 'investments':
            getInvestmentsData($pdo);
            break;
        case 'users':
            getUsersData($pdo);
            break;
        case 'announcements':
            getAnnouncementsData($pdo);
            break;
        case 'recent_activity':
            getRecentActivity($pdo);
            break;
        default:
            getDashboardOverview($pdo);
    }
}

/**
 * Handle POST requests for dashboard actions
 */
function handlePostRequest($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON input'
        ]);
        return;
    }

    $action = $input['action'] ?? '';

    switch ($action) {
        case 'add_announcement':
            addAnnouncement($pdo, $input);
            break;
        case 'delete_announcement':
            deleteAnnouncement($pdo, $input);
            break;
        case 'update_order_status':
            updateOrderStatus($pdo, $input);
            break;
        case 'update_investment_status':
            updateInvestmentStatus($pdo, $input);
            break;
        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
    }
}

/**
 * Get dashboard overview statistics
 */
function getDashboardOverview($pdo) {
    try {
        // Get total orders
        $stmt = $pdo->query("SELECT COUNT(*) as total_orders FROM orders");
        $totalOrders = $stmt->fetchColumn();

        // Get pending orders
        $stmt = $pdo->prepare("SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'pending'");
        $stmt->execute();
        $pendingOrders = $stmt->fetchColumn();

        // Get urgent orders (pending for more than 24 hours)
        $stmt = $pdo->prepare("SELECT COUNT(*) as urgent_orders FROM orders WHERE status = 'pending' AND created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        $stmt->execute();
        $urgentOrders = $stmt->fetchColumn();

        // Get total users
        $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
        $totalUsers = $stmt->fetchColumn();

        // Get new users this week
        $stmt = $pdo->prepare("SELECT COUNT(*) as new_users FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
        $stmt->execute();
        $newUsers = $stmt->fetchColumn();

        // Get total revenue
        $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total_revenue FROM orders WHERE status = 'completed'");
        $totalRevenue = $stmt->fetchColumn();

        // Get revenue this month
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as monthly_revenue FROM orders WHERE status = 'completed' AND created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')");
        $stmt->execute();
        $monthlyRevenue = $stmt->fetchColumn();

        // Get revenue last month for comparison
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as last_month_revenue FROM orders WHERE status = 'completed' AND created_at >= DATE_SUB(DATE_FORMAT(NOW(), '%Y-%m-01'), INTERVAL 1 MONTH) AND created_at < DATE_FORMAT(NOW(), '%Y-%m-01')");
        $stmt->execute();
        $lastMonthRevenue = $stmt->fetchColumn();

        // Calculate percentage change
        $revenueChange = 0;
        if ($lastMonthRevenue > 0) {
            $revenueChange = round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        }

        // Get orders change
        $stmt = $pdo->prepare("SELECT COUNT(*) as last_month_orders FROM orders WHERE created_at >= DATE_SUB(DATE_FORMAT(NOW(), '%Y-%m-01'), INTERVAL 1 MONTH) AND created_at < DATE_FORMAT(NOW(), '%Y-%m-01')");
        $stmt->execute();
        $lastMonthOrders = $stmt->fetchColumn();

        $ordersChange = 0;
        if ($lastMonthOrders > 0) {
            $ordersChange = round((($totalOrders - $lastMonthOrders) / $lastMonthOrders) * 100, 1);
        }

        // Get users change
        $stmt = $pdo->prepare("SELECT COUNT(*) as last_month_users FROM users WHERE created_at >= DATE_SUB(DATE_FORMAT(NOW(), '%Y-%m-01'), INTERVAL 1 MONTH) AND created_at < DATE_FORMAT(NOW(), '%Y-%m-01')");
        $stmt->execute();
        $lastMonthUsers = $stmt->fetchColumn();

        $usersChange = 0;
        if ($lastMonthUsers > 0) {
            $usersChange = round((($totalUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1);
        }

        echo json_encode([
            'success' => true,
            'data' => [
                'orders' => [
                    'total' => $totalOrders,
                    'pending' => $pendingOrders,
                    'urgent' => $urgentOrders,
                    'change' => $ordersChange
                ],
                'users' => [
                    'total' => $totalUsers,
                    'new_this_week' => $newUsers,
                    'change' => $usersChange
                ],
                'revenue' => [
                    'total' => round($totalRevenue, 2),
                    'this_month' => round($monthlyRevenue, 2),
                    'change' => $revenueChange
                ]
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get dashboard overview: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get orders data
 */
function getOrdersData($pdo) {
    try {
        $limit = (int)($_GET['limit'] ?? 10);
        $offset = (int)($_GET['offset'] ?? 0);

        // Get recent orders
        $stmt = $pdo->prepare("
            SELECT o.*, u.username, u.email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        $orders = $stmt->fetchAll();

        // Get order counts by status
        $stmt = $pdo->query("
            SELECT status, COUNT(*) as count 
            FROM orders 
            GROUP BY status
        ");
        $statusCounts = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'orders' => $orders,
                'status_counts' => $statusCounts
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get orders data: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get investments data
 */
function getInvestmentsData($pdo) {
    try {
        $limit = (int)($_GET['limit'] ?? 10);
        $offset = (int)($_GET['offset'] ?? 0);

        // Get total raised
        $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total_raised FROM investments WHERE status = 'confirmed'");
        $totalRaised = $stmt->fetchColumn();

        // Get this month's investments
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as monthly_amount FROM investments WHERE status = 'confirmed' AND created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')");
        $stmt->execute();
        $monthlyAmount = $stmt->fetchColumn();

        // Get total investors
        $stmt = $pdo->query("SELECT COUNT(DISTINCT investor_name) as total_investors FROM investments WHERE status = 'confirmed'");
        $totalInvestors = $stmt->fetchColumn();

        // Get goal progress (assuming goal is $150,000)
        $goal = 150000;
        $progress = round(($totalRaised / $goal) * 100, 1);

        // Get recent investments
        $stmt = $pdo->prepare("
            SELECT * FROM investments 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        $investments = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_raised' => round($totalRaised, 2),
                    'monthly_amount' => round($monthlyAmount, 2),
                    'total_investors' => $totalInvestors,
                    'goal_progress' => $progress,
                    'goal' => $goal
                ],
                'investments' => $investments
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get investments data: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get users data
 */
function getUsersData($pdo) {
    try {
        $limit = (int)($_GET['limit'] ?? 10);
        $offset = (int)($_GET['offset'] ?? 0);

        // Get recent users
        $stmt = $pdo->prepare("
            SELECT id, username, email, first_name, last_name, role, status, created_at 
            FROM users 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        $users = $stmt->fetchAll();

        // Get user counts by role
        $stmt = $pdo->query("
            SELECT role, COUNT(*) as count 
            FROM users 
            GROUP BY role
        ");
        $roleCounts = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'users' => $users,
                'role_counts' => $roleCounts
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get users data: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get announcements data
 */
function getAnnouncementsData($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT * FROM announcements 
            ORDER BY created_at DESC
        ");
        $announcements = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => $announcements
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get announcements data: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get recent activity
 */
function getRecentActivity($pdo) {
    try {
        // Get recent orders, investments, and user registrations
        $stmt = $pdo->query("
            (SELECT 'order' as type, id, created_at, 'New order placed' as description FROM orders ORDER BY created_at DESC LIMIT 5)
            UNION ALL
            (SELECT 'investment' as type, id, created_at, 'New investment received' as description FROM investments ORDER BY created_at DESC LIMIT 5)
            UNION ALL
            (SELECT 'user' as type, id, created_at, 'New user registered' as description FROM users ORDER BY created_at DESC LIMIT 5)
            ORDER BY created_at DESC
            LIMIT 15
        ");
        $activities = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => $activities
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to get recent activity: ' . $e->getMessage()
        ]);
    }
}

/**
 * Add new announcement
 */
function addAnnouncement($pdo, $input) {
    try {
        $required = ['title_en', 'title_fr', 'content_en', 'content_fr'];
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

        $stmt = $pdo->prepare("
            INSERT INTO announcements (title_en, title_fr, content_en, content_fr, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");

        $result = $stmt->execute([
            $input['title_en'],
            $input['title_fr'],
            $input['content_en'],
            $input['content_fr']
        ]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Announcement added successfully'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to add announcement'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add announcement: ' . $e->getMessage()
        ]);
    }
}

/**
 * Delete announcement
 */
function deleteAnnouncement($pdo, $input) {
    try {
        if (empty($input['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Announcement ID is required'
            ]);
            return;
        }

        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        $result = $stmt->execute([$input['id']]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Announcement deleted successfully'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete announcement'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete announcement: ' . $e->getMessage()
        ]);
    }
}

/**
 * Update order status
 */
function updateOrderStatus($pdo, $input) {
    try {
        $required = ['order_id', 'status'];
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

        $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$input['status'], $input['order_id']]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Order status updated successfully'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update order status'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update order status: ' . $e->getMessage()
        ]);
    }
}

/**
 * Update investment status
 */
function updateInvestmentStatus($pdo, $input) {
    try {
        $required = ['investment_id', 'status'];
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

        $stmt = $pdo->prepare("UPDATE investments SET status = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$input['status'], $input['investment_id']]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Investment status updated successfully'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update investment status'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update investment status: ' . $e->getMessage()
        ]);
    }
}

// End of file