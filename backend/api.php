<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';
require_once 'session.php';

// Get the endpoint from URL - support multiple server configurations
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';

// Method 1: Direct access (api.php/login)
if (strpos($request_uri, 'api.php') !== false) {
    // Extract endpoint after api.php/
    $parts = explode('api.php/', $request_uri);
    $endpoint = $parts[1] ?? '';
}

// Method 2: Clean URL (api/login)
else {
    $path = parse_url($request_uri, PHP_URL_PATH) ?? '';
    $path = str_replace('/api.php', '', $path); // Remove script name if present
    $path_parts = explode('/', trim($path, '/'));
    $endpoint = $path_parts[count($path_parts) - 1] ?? '';
}

// Debug: Log the endpoint for troubleshooting
error_log("API Endpoint detected: " . $endpoint);
error_log("Request URI: " . $request_uri);
error_log("Script Name: " . $script_name);

// Route the request
switch ($endpoint) {
    case 'login':
        require_once 'login.php';
        break;
    case 'logout':
        handleLogout();
        break;
    case 'expenses':
        require_once 'expense_actions.php';
        break;
    case 'products':
        require_once 'product_actions.php';
        break;
    case 'clients':
        require_once 'client_actions.php';
        break;
    case 'sales':
        require_once 'sales_actions.php';
        break;
    case 'reports':
        require_once 'reports_actions.php';
        break;
    case 'users':
        require_once 'user_actions.php';
        break;
    case 'services':
        require_once 'service_actions.php';
        break;
    case 'dashboard':
        handleDashboard();
        break;
    case 'profit_loss':
        require_once 'api_profit_loss.php';
        break;
    case 'reports_list':
        require_once 'api_reports_list.php';
        break;
    default:
        // Return helpful error message with available endpoints
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found',
            'debug_info' => [
                'request_uri' => $request_uri,
                'detected_endpoint' => $endpoint,
                'script_name' => $script_name,
                'available_endpoints' => [
                    'login' => 'POST /api/login',
                    'logout' => 'GET /api/logout',
                    'dashboard' => 'GET /api/dashboard',
                    'expenses' => 'GET/POST/PUT/DELETE /api/expenses',
                    'products' => 'GET/POST/PUT/DELETE /api/products',
                    'clients' => 'GET/POST/PUT/DELETE /api/clients',
                    'sales' => 'GET/POST/PUT/DELETE /api/sales',
                    'reports' => 'GET/POST /api/reports',
                    'users' => 'GET/POST /api/users (Admin only)'
                ]
            ]
        ]);
        break;
}

function handleLogout()
{
    session_start();
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
}

function handleDashboard()
{
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Access denied. Please login first.']);
        exit;
    }

    global $conn;
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];

    $dashboard_data = [];

    // Get summary stats
    if ($user_role === 'ADMIN') {
        // Admin can see all data
        $sales_sql = "SELECT COUNT(*) as total_sales, SUM(final_amount) as total_revenue FROM sale";
        $expenses_sql = "SELECT COUNT(*) as total_expenses, SUM(amount) as total_expenses_amount FROM expense";
        $products_sql = "SELECT COUNT(*) as total_products, SUM(stock_quantity) as total_stock FROM product";
        $clients_sql = "SELECT COUNT(*) as total_clients FROM client";
    }
    else {
        // Cashier can only see their data
        $sales_sql = "SELECT COUNT(*) as total_sales, SUM(final_amount) as total_revenue FROM sale WHERE user_id = ?";
        $expenses_sql = "SELECT COUNT(*) as total_expenses, SUM(amount) as total_expenses_amount FROM expense WHERE user_id = ?";
        $products_sql = "SELECT COUNT(*) as total_products, SUM(stock_quantity) as total_stock FROM product";
        $clients_sql = "SELECT COUNT(*) as total_clients FROM client";
    }

    // Get sales stats
    $sales_stmt = mysqli_prepare($conn, $sales_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($sales_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($sales_stmt);
    $sales_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($sales_stmt));

    // Get expenses stats
    $expenses_stmt = mysqli_prepare($conn, $expenses_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($expenses_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($expenses_stmt);
    $expenses_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($expenses_stmt));

    // Get products stats
    $products_stmt = mysqli_prepare($conn, $products_sql);
    mysqli_stmt_execute($products_stmt);
    $products_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($products_stmt));

    // Get clients stats
    $clients_stmt = mysqli_prepare($conn, $clients_sql);
    mysqli_stmt_execute($clients_stmt);
    $clients_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($clients_stmt));

    // Calculate profit
    $total_revenue = $sales_stats['total_revenue'] ?? 0;
    $total_expenses = $expenses_stats['total_expenses_amount'] ?? 0;
    $profit = $total_revenue - $total_expenses;

    // Get recent sales (last 5)
    $recent_sales_sql = "SELECT s.invoice_no, c.full_name as client_name, s.final_amount, s.sale_date 
                      FROM sale s 
                      LEFT JOIN client c ON s.client_id = c.client_id 
                      " . ($user_role !== 'ADMIN' ? "WHERE s.user_id = ?" : "") . "
                      ORDER BY s.sale_date DESC 
                      LIMIT 5";

    $recent_sales_stmt = mysqli_prepare($conn, $recent_sales_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($recent_sales_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($recent_sales_stmt);
    $recent_sales_result = mysqli_stmt_get_result($recent_sales_stmt);
    $recent_sales = [];

    while ($row = mysqli_fetch_assoc($recent_sales_result)) {
        $recent_sales[] = $row;
    }

    // Get recent expenses (last 5)
    $recent_expenses_sql = "SELECT expense_name, amount, expense_date 
                          FROM expense 
                          " . ($user_role !== 'ADMIN' ? "WHERE user_id = ?" : "") . "
                          ORDER BY expense_date DESC 
                          LIMIT 5";

    $recent_expenses_stmt = mysqli_prepare($conn, $recent_expenses_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($recent_expenses_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($recent_expenses_stmt);
    $recent_expenses_result = mysqli_stmt_get_result($recent_expenses_stmt);
    $recent_expenses = [];

    while ($row = mysqli_fetch_assoc($recent_expenses_result)) {
        $recent_expenses[] = $row;
    }

    // Get low stock products (last 5)
    $low_stock_sql = "SELECT product_name, stock_quantity FROM product WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 5";
    $low_stock_result = mysqli_query($conn, $low_stock_sql);
    $low_stock_products = [];
    while ($row = mysqli_fetch_assoc($low_stock_result)) {
        $low_stock_products[] = $row;
    }

    $dashboard_data = [
        'stats' => [
            'total_sales' => $sales_stats['total_sales'] ?? 0,
            'total_revenue' => $total_revenue,
            'total_expenses' => $expenses_stats['total_expenses'] ?? 0,
            'total_expenses_amount' => $total_expenses,
            'profit' => $profit,
            'total_products' => $products_stats['total_products'] ?? 0,
            'total_stock' => $products_stats['total_stock'] ?? 0,
            'total_clients' => $clients_stats['total_clients'] ?? 0
        ],
        'recent_sales' => $recent_sales,
        'recent_expenses' => $recent_expenses,
        'low_stock_products' => $low_stock_products
    ];

    echo json_encode(['success' => true, 'data' => $dashboard_data]);
}
?>
