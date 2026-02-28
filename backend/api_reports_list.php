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

if ($method === 'GET') {
    getReportsList();
} elseif ($method === 'POST') {
    generateReport();
} elseif ($method === 'DELETE') {
    deleteReport();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

function getReportsList()
{
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    $filter_type = $_GET['filter_type'] ?? 'all'; // all, sales, expense, profit_loss
    $filter_period = $_GET['filter_period'] ?? 'all'; // all, monthly, quarterly, yearly
    $filter_format = $_GET['filter_format'] ?? 'all'; // all, pdf, excel
    
    // Build WHERE clause
    $where_conditions = [];
    $params = [];
    $types = '';
    
    if ($user_role !== 'ADMIN') {
        $where_conditions[] = "r.user_id = ?";
        $params[] = $user_id;
        $types .= 'i';
    }
    
    if ($filter_type !== 'all') {
        $where_conditions[] = "r.report_type = ?";
        $params[] = $filter_type;
        $types .= 's';
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    $sql = "SELECT 
                r.report_id,
                r.report_type,
                r.generated_at,
                r.file_path,
                u.full_name as author,
                CASE 
                    WHEN r.report_type = 'sales' THEN 'Sales'
                    WHEN r.report_type = 'expenses' THEN 'Expense'
                    WHEN r.report_type = 'profit_loss' THEN 'Profit & Loss'
                    ELSE r.report_type
                END as category_name,
                CASE 
                    WHEN r.file_path LIKE '%.pdf' THEN 'PDF'
                    WHEN r.file_path LIKE '%.xls%' THEN 'Excel'
                    ELSE 'JSON'
                END as file_type,
                CASE 
                    WHEN r.file_path LIKE '%.pdf' THEN 245760
                    WHEN r.file_path LIKE '%.xls%' THEN 524288
                    ELSE 16384
                END as file_size
            FROM report r
            LEFT JOIN users u ON r.user_id = u.user_id
            $where_clause
            ORDER BY r.generated_at DESC
            LIMIT 50";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $reports = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Format date
        $date = new DateTime($row['generated_at']);
        $row['formatted_date'] = $date->format('M j, Y');
        
        // Format file size
        $size = $row['file_size'];
        if ($size >= 1048576) {
            $row['formatted_size'] = round($size / 1048576, 1) . ' MB';
        } else {
            $row['formatted_size'] = round($size / 1024, 1) . ' KB';
        }
        
        // Add file icon class
        switch ($row['file_type']) {
            case 'PDF':
                $row['icon_class'] = 'rfi-pdf';
                break;
            case 'Excel':
                $row['icon_class'] = 'rfi-xls';
                break;
            default:
                $row['icon_class'] = 'rfi-pdf';
        }
        
        // Add badge class based on category
        switch ($row['category_name']) {
            case 'Sales':
                $row['badge_class'] = 'b-g';
                break;
            case 'Expense':
                $row['badge_class'] = 'b-r';
                break;
            case 'Profit & Loss':
                $row['badge_class'] = 'b-b';
                break;
            default:
                $row['badge_class'] = 'b-a';
        }
        
        $reports[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'reports' => $reports,
        'filters' => [
            'type' => $filter_type,
            'period' => $filter_period,
            'format' => $filter_format
        ]
    ]);
}

function generateReport()
{
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $report_type = $_POST['report_type'] ?? '';
    $period = $_POST['period'] ?? 'monthly';
    $format = $_POST['format'] ?? 'pdf';
    
    if (empty($report_type)) {
        echo json_encode(['success' => false, 'message' => 'Report type is required']);
        return;
    }
    
    // Set date range based on period
    switch ($period) {
        case 'monthly':
            $start_date = date('Y-m-01');
            $end_date = date('Y-m-t');
            break;
        case 'quarterly':
            $current_month = date('n');
            $quarter_start = ((ceil($current_month / 3) - 1) * 3) + 1;
            $start_date = date('Y-m-d', mktime(0, 0, 0, $quarter_start, 1, date('Y')));
            $end_date = date('Y-m-t', mktime(0, 0, 0, $quarter_start + 2, 1, date('Y')));
            break;
        case 'yearly':
            $start_date = date('Y-01-01');
            $end_date = date('Y-12-31');
            break;
        default:
            $start_date = date('Y-m-01');
            $end_date = date('Y-m-t');
    }
    
    // Generate report data based on type
    $report_data = [];
    switch ($report_type) {
        case 'sales':
            $report_data = generateSalesReport($user_id, $start_date, $end_date);
            break;
        case 'expenses':
            $report_data = generateExpensesReport($user_id, $start_date, $end_date);
            break;
        case 'profit_loss':
            $report_data = generateProfitLossReport($user_id, $start_date, $end_date);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid report type']);
            return;
    }
    
    // Create report file
    $filename = 'report_' . $report_type . '_' . $period . '_' . date('Y-m-d_H-i-s') . '.' . $format;
    $filepath = 'reports/' . $filename;
    
    // Create reports directory if it doesn't exist
    if (!file_exists('reports')) {
        mkdir('reports', 0777, true);
    }
    
    // Save report to file (simplified - in real implementation would generate PDF/Excel)
    $report_content = json_encode([
        'type' => $report_type,
        'period' => $period,
        'generated_at' => date('Y-m-d H:i:s'),
        'data' => $report_data
    ], JSON_PRETTY_PRINT);
    
    if (file_put_contents($filepath, $report_content)) {
        // Save report record to database
        $sql = "INSERT INTO report (report_type, generated_at, user_id, file_path) VALUES (?, NOW(), ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sis", $report_type, $user_id, $filepath);
        
        if (mysqli_stmt_execute($stmt)) {
            $report_id = mysqli_insert_id($conn);
            echo json_encode([
                'success' => true,
                'message' => 'Report generated successfully',
                'report_id' => $report_id,
                'filename' => $filename,
                'filepath' => $filepath
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save report record']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to generate report file']);
    }
}

function generateSalesReport($user_id, $start_date, $end_date)
{
    global $conn;
    
    $user_role = $_SESSION['role'];
    $user_filter = ($user_role !== 'ADMIN') ? "AND user_id = ?" : "";
    
    $sql = "SELECT 
                COUNT(*) as total_sales,
                SUM(final_amount) as total_revenue,
                AVG(final_amount) as avg_sale_amount
            FROM sale 
            WHERE sale_date BETWEEN ? AND ? $user_filter";
    
    $stmt = mysqli_prepare($conn, $sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($stmt, "ssi", $start_date, $end_date, $user_id);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    }
    mysqli_stmt_execute($stmt);
    
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function generateExpensesReport($user_id, $start_date, $end_date)
{
    global $conn;
    
    $user_role = $_SESSION['role'];
    $user_filter = ($user_role !== 'ADMIN') ? "AND user_id = ?" : "";
    
    $sql = "SELECT 
                COUNT(*) as total_expenses,
                SUM(amount) as total_expenses_amount,
                AVG(amount) as avg_expense_amount
            FROM expense 
            WHERE expense_date BETWEEN ? AND ? $user_filter";
    
    $stmt = mysqli_prepare($conn, $sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($stmt, "ssi", $start_date, $end_date, $user_id);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    }
    mysqli_stmt_execute($stmt);
    
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function generateProfitLossReport($user_id, $start_date, $end_date)
{
    global $conn;
    
    $user_role = $_SESSION['role'];
    $user_filter = ($user_role !== 'ADMIN') ? "AND user_id = ?" : "";
    
    $revenue_sql = "SELECT SUM(final_amount) as total_revenue FROM sale 
                    WHERE sale_date BETWEEN ? AND ? $user_filter";
    $expenses_sql = "SELECT SUM(amount) as total_expenses FROM expense 
                    WHERE expense_date BETWEEN ? AND ? $user_filter";
    
    $revenue_stmt = mysqli_prepare($conn, $revenue_sql);
    $expenses_stmt = mysqli_prepare($conn, $expenses_sql);
    
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($revenue_stmt, "ssi", $start_date, $end_date, $user_id);
        mysqli_stmt_bind_param($expenses_stmt, "ssi", $start_date, $end_date, $user_id);
    } else {
        mysqli_stmt_bind_param($revenue_stmt, "ss", $start_date, $end_date);
        mysqli_stmt_bind_param($expenses_stmt, "ss", $start_date, $end_date);
    }
    
    mysqli_stmt_execute($revenue_stmt);
    mysqli_stmt_execute($expenses_stmt);
    
    $revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($revenue_stmt))['total_revenue'] ?? 0;
    $expenses = mysqli_fetch_assoc(mysqli_stmt_get_result($expenses_stmt))['total_expenses'] ?? 0;
    $profit = $revenue - $expenses;
    
    return [
        'total_revenue' => $revenue,
        'total_expenses' => $expenses,
        'profit' => $profit,
        'profit_margin' => $revenue > 0 ? round(($profit / $revenue) * 100, 2) : 0
    ];
}

function deleteReport()
{
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    $report_id = $input['report_id'] ?? 0;
    
    if ($report_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid report ID']);
        return;
    }
    
    // Build WHERE clause based on user role
    $where_clause = ($user_role !== 'ADMIN') ? "WHERE report_id = ? AND user_id = ?" : "WHERE report_id = ?";
    $params = ($user_role !== 'ADMIN') ? [$report_id, $user_id] : [$report_id];
    $types = ($user_role !== 'ADMIN') ? "ii" : "i";
    
    // Get file path before deleting
    $file_sql = "SELECT file_path FROM report $where_clause";
    $file_stmt = mysqli_prepare($conn, $file_sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($file_stmt, $types, ...$params);
    }
    mysqli_stmt_execute($file_stmt);
    $file_result = mysqli_stmt_get_result($file_stmt);
    $file_row = mysqli_fetch_assoc($file_result);
    
    if (!$file_row) {
        echo json_encode(['success' => false, 'message' => 'Report not found or access denied']);
        return;
    }
    
    // Delete from database
    $delete_sql = "DELETE FROM report $where_clause";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($delete_stmt, $types, ...$params);
    }
    
    if (mysqli_stmt_execute($delete_stmt)) {
        // Delete file if it exists
        $file_path = $file_row['file_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        echo json_encode(['success' => true, 'message' => 'Report deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete report']);
    }
}
?>
