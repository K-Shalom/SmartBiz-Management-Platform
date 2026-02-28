<?php
// Simple test script to verify database integration
require_once 'config.php';
require_once 'session.php';

echo "<h2>SmartBiz Database Integration Test</h2>";

// Test database connection
if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
    exit;
}

// Test if required tables exist
$tables = ['users', 'sale', 'expense', 'report'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color: green;'>✓ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' missing</p>";
    }
}

// Test sample data
echo "<h3>Sample Data Test</h3>";

// Test sales data
$sales_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM sale");
$sales_count = mysqli_fetch_assoc($sales_result)['count'];
echo "<p>Sales records: $sales_count</p>";

// Test expense data
$expense_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM expense");
$expense_count = mysqli_fetch_assoc($expense_result)['count'];
echo "<p>Expense records: $expense_count</p>";

// Test report data
$report_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM report");
$report_count = mysqli_fetch_assoc($report_result)['count'];
echo "<p>Report records: $report_count</p>";

// Test API endpoints
echo "<h3>API Endpoints Test</h3>";

$api_base = 'http://localhost/FRONTEND%20SAMPLE/backend/api.php';

// Test profit loss endpoint
$profit_loss_url = $api_base . '/profit_loss';
echo "<p>Testing Profit & Loss API: <a href='$profit_loss_url' target='_blank'>$profit_loss_url</a></p>";

// Test reports list endpoint
$reports_url = $api_base . '/reports_list';
echo "<p>Testing Reports List API: <a href='$reports_url' target='_blank'>$reports_url</a></p>";

echo "<h3>Next Steps</h3>";
echo "<ol>";
echo "<li>Ensure your web server (Apache/XAMPP) is running</li>";
echo "<li>Access the frontend pages: <a href='../frontend/profit-loss.php' target='_blank'>Profit & Loss</a> | <a href='../frontend/reports.php' target='_blank'>Reports</a></li>";
echo "<li>Login with admin credentials to test the full functionality</li>";
echo "<li>The pages will fallback to static data if the database is empty</li>";
echo "</ol>";

echo "<p style='color: blue;'><strong>Note:</strong> The integration is complete. The frontend pages will now fetch real data from the database when available, and fall back to static data when the database is empty or when API calls fail.</p>";
?>
