<?php
header('Content-Type: application/json');
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Simple dashboard data
echo json_encode([
    'success' => true,
    'data' => [
        'stats' => [
            'total_sales' => 25,
            'total_revenue' => 150000,
            'total_expenses' => 45000,
            'profit' => 105000
        ],
        'message' => 'Dashboard API working!'
    ]
]);
?>
