<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo json_encode([
        'success' => true,
        'message' => 'API is working!',
        'username' => $username,
        'password' => $password,
        'connection' => $conn ? 'Database connected' : 'Database failed'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Use POST method',
        'method' => $_SERVER['REQUEST_METHOD']
    ]);
}
?>
