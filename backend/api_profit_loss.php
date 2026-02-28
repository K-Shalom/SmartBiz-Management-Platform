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
    getProfitLossData();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

function getProfitLossData()
{
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    $period = $_GET['period'] ?? 'quarterly'; // monthly, quarterly, yearly
    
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
    
    // Build WHERE clause based on user role
    $user_filter = ($user_role !== 'ADMIN') ? "AND user_id = ?" : "";
    
    // Get current period data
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
    
    $current_revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($revenue_stmt))['total_revenue'] ?? 0;
    $current_expenses = mysqli_fetch_assoc(mysqli_stmt_get_result($expenses_stmt))['total_expenses'] ?? 0;
    $current_profit = $current_revenue - $current_expenses;
    $current_margin = $current_revenue > 0 ? ($current_profit / $current_revenue) * 100 : 0;
    
    // Get previous period data for comparison
    $prev_start_date = date('Y-m-d', strtotime($start_date . ' -1 month'));
    $prev_end_date = date('Y-m-d', strtotime($end_date . ' -1 month'));
    
    $prev_revenue_stmt = mysqli_prepare($conn, $revenue_sql);
    $prev_expenses_stmt = mysqli_prepare($conn, $expenses_sql);
    
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($prev_revenue_stmt, "ssi", $prev_start_date, $prev_end_date, $user_id);
        mysqli_stmt_bind_param($prev_expenses_stmt, "ssi", $prev_start_date, $prev_end_date, $user_id);
    } else {
        mysqli_stmt_bind_param($prev_revenue_stmt, "ss", $prev_start_date, $prev_end_date);
        mysqli_stmt_bind_param($prev_expenses_stmt, "ss", $prev_start_date, $prev_end_date);
    }
    
    mysqli_stmt_execute($prev_revenue_stmt);
    mysqli_stmt_execute($prev_expenses_stmt);
    
    $prev_revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($prev_revenue_stmt))['total_revenue'] ?? 0;
    $prev_expenses = mysqli_fetch_assoc(mysqli_stmt_get_result($prev_expenses_stmt))['total_expenses'] ?? 0;
    $prev_profit = $prev_revenue - $prev_expenses;
    
    // Calculate percentages
    $revenue_change = $prev_revenue > 0 ? (($current_revenue - $prev_revenue) / $prev_revenue) * 100 : 0;
    $expenses_change = $prev_expenses > 0 ? (($current_expenses - $prev_expenses) / $prev_expenses) * 100 : 0;
    $profit_change = $prev_profit > 0 ? (($current_profit - $prev_profit) / $prev_profit) * 100 : 0;
    
    // Get weekly data for chart (last 8 weeks)
    $chart_sql = "SELECT 
                    YEARWEEK(sale_date, 1) as week,
                    SUM(final_amount) as revenue,
                    0 as expenses
                  FROM sale 
                  WHERE sale_date >= DATE_SUB(CURRENT_DATE, INTERVAL 8 WEEK) $user_filter
                  GROUP BY YEARWEEK(sale_date, 1)
                  UNION ALL
                  SELECT 
                    YEARWEEK(expense_date, 1) as week,
                    0 as revenue,
                    SUM(amount) as expenses
                  FROM expense 
                  WHERE expense_date >= DATE_SUB(CURRENT_DATE, INTERVAL 8 WEEK) $user_filter
                  GROUP BY YEARWEEK(expense_date, 1)
                  ORDER BY week";
    
    $chart_stmt = mysqli_prepare($conn, $chart_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($chart_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($chart_stmt);
    $chart_result = mysqli_stmt_get_result($chart_stmt);
    
    $chart_data = [];
    $weekly_data = [];
    
    while ($row = mysqli_fetch_assoc($chart_result)) {
        $week = $row['week'];
        if (!isset($weekly_data[$week])) {
            $weekly_data[$week] = ['revenue' => 0, 'expenses' => 0, 'profit' => 0];
        }
        $weekly_data[$week]['revenue'] += $row['revenue'];
        $weekly_data[$week]['expenses'] += $row['expenses'];
    }
    
    // Calculate profit for each week
    foreach ($weekly_data as $week => $data) {
        $weekly_data[$week]['profit'] = $data['revenue'] - $data['expenses'];
        $chart_data[] = [
            'week' => $week,
            'revenue' => $data['revenue'],
            'expenses' => $data['expenses'],
            'profit' => $data['profit']
        ];
    }
    
    // Get monthly breakdown for table
    $monthly_sql = "SELECT 
                     DATE_FORMAT(sale_date, '%Y-%m') as month,
                     SUM(final_amount) as revenue,
                     0 as expenses
                    FROM sale 
                    WHERE sale_date >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH) $user_filter
                    GROUP BY DATE_FORMAT(sale_date, '%Y-%m')
                    UNION ALL
                    SELECT 
                     DATE_FORMAT(expense_date, '%Y-%m') as month,
                     0 as revenue,
                     SUM(amount) as expenses
                    FROM expense 
                    WHERE expense_date >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH) $user_filter
                    GROUP BY DATE_FORMAT(expense_date, '%Y-%m')
                    ORDER BY month";
    
    $monthly_stmt = mysqli_prepare($conn, $monthly_sql);
    if ($user_role !== 'ADMIN') {
        mysqli_stmt_bind_param($monthly_stmt, "i", $user_id);
    }
    mysqli_stmt_execute($monthly_stmt);
    $monthly_result = mysqli_stmt_get_result($monthly_stmt);
    
    $monthly_data = [];
    $monthly_summary = [];
    
    while ($row = mysqli_fetch_assoc($monthly_result)) {
        $month = $row['month'];
        if (!isset($monthly_summary[$month])) {
            $monthly_summary[$month] = ['revenue' => 0, 'expenses' => 0];
        }
        $monthly_summary[$month]['revenue'] += $row['revenue'];
        $monthly_summary[$month]['expenses'] += $row['expenses'];
    }
    
    // Calculate profit and profit margin for each month
    foreach ($monthly_summary as $month => $data) {
        $profit = $data['revenue'] - $data['expenses'];
        $margin = $data['revenue'] > 0 ? ($profit / $data['revenue']) * 100 : 0;
        
        $monthly_data[] = [
            'month' => $month,
            'revenue' => $data['revenue'],
            'expenses' => $data['expenses'],
            'profit' => $profit,
            'margin' => round($margin, 1)
        ];
    }
    
    // Sort by month
    usort($monthly_data, function($a, $b) {
        return strcmp($a['month'], $b['month']);
    });
    
    echo json_encode([
        'success' => true,
        'data' => [
            'kpi' => [
                'revenue' => [
                    'value' => $current_revenue,
                    'previous' => $prev_revenue,
                    'change' => round($revenue_change, 1)
                ],
                'expenses' => [
                    'value' => $current_expenses,
                    'previous' => $prev_expenses,
                    'change' => round($expenses_change, 1)
                ],
                'profit' => [
                    'value' => $current_profit,
                    'previous' => $prev_profit,
                    'change' => round($profit_change, 1),
                    'margin' => round($current_margin, 1)
                ]
            ],
            'chart_data' => $chart_data,
            'monthly_data' => array_slice($monthly_data, -6), // Last 6 months
            'period' => $period,
            'date_range' => [
                'start' => $start_date,
                'end' => $end_date
            ]
        ]
    ]);
}
?>
