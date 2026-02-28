<?php
header('Content-Type: application/json');
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Access denied. Please login first.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        handleGetReport();
        break;
    case 'POST':
        handlePostReport();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetReport()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $report_type = $_GET['type'] ?? '';
    $start_date = $_GET['start_date'] ?? date('Y-m-01'); // Default to first day of current month
    $end_date = $_GET['end_date'] ?? date('Y-m-t'); // Default to last day of current month

    if (empty($report_type)) {
        echo json_encode(['success' => false, 'message' => 'Report type is required']);
        return;
    }

    switch ($report_type) {
        case 'sales':
            getSalesReport($user_id, $start_date, $end_date);
            break;
        case 'expenses':
            getExpensesReport($user_id, $start_date, $end_date);
            break;
        case 'profit_loss':
            getProfitLossReport($user_id, $start_date, $end_date);
            break;
        case 'inventory':
            getInventoryReport();
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid report type']);
            break;
    }
}

function getSalesReport($user_id, $start_date, $end_date)
{
    global $conn;

    // Get sales summary
    $summary_sql = "SELECT 
                    COUNT(*) as total_sales,
                    SUM(final_amount) as total_revenue,
                    AVG(final_amount) as avg_sale_amount
                   FROM sale 
                   WHERE sale_date BETWEEN ? AND ? 
                   AND user_id = ?";

    $stmt = mysqli_prepare($conn, $summary_sql);
    mysqli_stmt_bind_param($stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($stmt);
    $summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Get daily sales
    $daily_sql = "SELECT 
                  DATE(sale_date) as date,
                  COUNT(*) as sales_count,
                  SUM(final_amount) as daily_revenue
                 FROM sale 
                 WHERE sale_date BETWEEN ? AND ? 
                 AND user_id = ?
                 GROUP BY DATE(sale_date)
                 ORDER BY date";

    $daily_stmt = mysqli_prepare($conn, $daily_sql);
    mysqli_stmt_bind_param($daily_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($daily_stmt);
    $daily_result = mysqli_stmt_get_result($daily_stmt);
    $daily_sales = [];

    while ($row = mysqli_fetch_assoc($daily_result)) {
        $daily_sales[] = $row;
    }

    // Get top products
    $products_sql = "SELECT 
                     p.product_name,
                     SUM(sd.quantity) as total_sold,
                     SUM(sd.subtotal) as total_revenue
                    FROM sale_detail sd
                    JOIN sale s ON sd.sale_id = s.sale_id
                    JOIN product p ON sd.product_id = p.product_id
                    WHERE s.sale_date BETWEEN ? AND ? 
                    AND s.user_id = ?
                    GROUP BY p.product_id, p.product_name
                    ORDER BY total_sold DESC
                    LIMIT 10";

    $products_stmt = mysqli_prepare($conn, $products_sql);
    mysqli_stmt_bind_param($products_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($products_stmt);
    $products_result = mysqli_stmt_get_result($products_stmt);
    $top_products = [];

    while ($row = mysqli_fetch_assoc($products_result)) {
        $top_products[] = $row;
    }

    echo json_encode([
        'success' => true,
        'summary' => $summary,
        'daily_sales' => $daily_sales,
        'top_products' => $top_products
    ]);
}

function getExpensesReport($user_id, $start_date, $end_date)
{
    global $conn;

    // Get expenses summary
    $summary_sql = "SELECT 
                    COUNT(*) as total_expenses,
                    SUM(amount) as total_expenses_amount,
                    AVG(amount) as avg_expense_amount
                   FROM expense 
                   WHERE expense_date BETWEEN ? AND ? 
                   AND user_id = ?";

    $stmt = mysqli_prepare($conn, $summary_sql);
    mysqli_stmt_bind_param($stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($stmt);
    $summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Get daily expenses
    $daily_sql = "SELECT 
                  DATE(expense_date) as date,
                  COUNT(*) as expenses_count,
                  SUM(amount) as daily_expenses
                 FROM expense 
                 WHERE expense_date BETWEEN ? AND ? 
                 AND user_id = ?
                 GROUP BY DATE(expense_date)
                 ORDER BY date";

    $daily_stmt = mysqli_prepare($conn, $daily_sql);
    mysqli_stmt_bind_param($daily_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($daily_stmt);
    $daily_result = mysqli_stmt_get_result($daily_stmt);
    $daily_expenses = [];

    while ($row = mysqli_fetch_assoc($daily_result)) {
        $daily_expenses[] = $row;
    }

    // Get expense categories (by name pattern)
    $categories_sql = "SELECT 
                       expense_name,
                       SUM(amount) as category_total
                      FROM expense 
                      WHERE expense_date BETWEEN ? AND ? 
                      AND user_id = ?
                      GROUP BY expense_name
                      ORDER BY category_total DESC
                      LIMIT 10";

    $categories_stmt = mysqli_prepare($conn, $categories_sql);
    mysqli_stmt_bind_param($categories_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($categories_stmt);
    $categories_result = mysqli_stmt_get_result($categories_stmt);
    $expense_categories = [];

    while ($row = mysqli_fetch_assoc($categories_result)) {
        $expense_categories[] = $row;
    }

    echo json_encode([
        'success' => true,
        'summary' => $summary,
        'daily_expenses' => $daily_expenses,
        'expense_categories' => $expense_categories
    ]);
}

function getProfitLossReport($user_id, $start_date, $end_date)
{
    global $conn;

    // Get total revenue
    $revenue_sql = "SELECT SUM(final_amount) as total_revenue FROM sale 
                    WHERE sale_date BETWEEN ? AND ? AND user_id = ?";
    $revenue_stmt = mysqli_prepare($conn, $revenue_sql);
    mysqli_stmt_bind_param($revenue_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($revenue_stmt);
    $revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($revenue_stmt))['total_revenue'] ?? 0;

    // Get total expenses
    $expenses_sql = "SELECT SUM(amount) as total_expenses FROM expense 
                    WHERE expense_date BETWEEN ? AND ? AND user_id = ?";
    $expenses_stmt = mysqli_prepare($conn, $expenses_sql);
    mysqli_stmt_bind_param($expenses_stmt, "ssi", $start_date, $end_date, $user_id);
    mysqli_stmt_execute($expenses_stmt);
    $expenses = mysqli_fetch_assoc(mysqli_stmt_get_result($expenses_stmt))['total_expenses'] ?? 0;

    // Calculate profit/loss
    $profit = $revenue - $expenses;
    $profit_margin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

    // Get monthly breakdown
    $monthly_sql = "SELECT 
                     DATE_FORMAT(sale_date, '%Y-%m') as month,
                     SUM(final_amount) as revenue,
                     0 as expenses
                    FROM sale 
                    WHERE sale_date BETWEEN ? AND ? 
                    AND user_id = ?
                    GROUP BY DATE_FORMAT(sale_date, '%Y-%m')
                    UNION ALL
                    SELECT 
                     DATE_FORMAT(expense_date, '%Y-%m') as month,
                     0 as revenue,
                     SUM(amount) as expenses
                    FROM expense 
                    WHERE expense_date BETWEEN ? AND ? 
                    AND user_id = ?
                    GROUP BY DATE_FORMAT(expense_date, '%Y-%m')
                    ORDER BY month";

    $monthly_stmt = mysqli_prepare($conn, $monthly_sql);
    mysqli_stmt_bind_param($monthly_stmt, "ssissi", $start_date, $end_date, $user_id, $start_date, $end_date, $user_id);
    mysqli_stmt_execute($monthly_stmt);
    $monthly_result = mysqli_stmt_get_result($monthly_stmt);
    $monthly_data = [];

    while ($row = mysqli_fetch_assoc($monthly_result)) {
        $monthly_data[] = $row;
    }

    echo json_encode([
        'success' => true,
        'total_revenue' => $revenue,
        'total_expenses' => $expenses,
        'profit' => $profit,
        'profit_margin' => round($profit_margin, 2),
        'monthly_breakdown' => $monthly_data
    ]);
}

function getInventoryReport()
{
    global $conn;

    // Get current inventory
    $inventory_sql = "SELECT 
                       product_id,
                       product_name,
                       description,
                       unit_price,
                       stock_quantity,
                       (unit_price * stock_quantity) as total_value
                      FROM product 
                      ORDER BY total_value DESC";

    $stmt = mysqli_prepare($conn, $inventory_sql);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $inventory = [];

    $total_products = 0;
    $total_stock_value = 0;
    $low_stock_items = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $inventory[] = $row;
        $total_products++;
        $total_stock_value += $row['total_value'];

        // Check for low stock (less than 10 items)
        if ($row['stock_quantity'] < 10) {
            $low_stock_items[] = $row;
        }
    }

    echo json_encode([
        'success' => true,
        'inventory' => $inventory,
        'summary' => [
            'total_products' => $total_products,
            'total_stock_value' => $total_stock_value,
            'low_stock_items' => count($low_stock_items),
            'low_stock_details' => $low_stock_items
        ]
    ]);
}

function handlePostReport()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $report_type = $_POST['report_type'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    if (empty($report_type)) {
        echo json_encode(['success' => false, 'message' => 'Report type is required']);
        return;
    }

    // Generate report data
    ob_start();
    handleGetReport();
    $report_data = ob_get_clean();

    // Create report file
    $filename = 'report_' . $report_type . '_' . date('Y-m-d_H-i-s') . '.json';
    $filepath = 'reports/' . $filename;

    // Create reports directory if it doesn't exist
    if (!file_exists('reports')) {
        mkdir('reports', 0777, true);
    }

    // Save report to file
    if (file_put_contents($filepath, $report_data)) {
        // Save report record to database
        $sql = "INSERT INTO report (report_type, generated_at, user_id, file_path) VALUES (?, NOW(), ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sis", $report_type, $user_id, $filepath);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                'success' => true,
                'message' => 'Report generated successfully',
                'filename' => $filename,
                'filepath' => $filepath
            ]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Failed to save report record: ' . mysqli_error($conn)]);
        }
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to generate report file']);
    }
}
?>
