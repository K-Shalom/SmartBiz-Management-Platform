<?php
header('Content-Type: application/json');
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
        exit;
    }

    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]);
        exit;
    }

    // Updated column name to user_id based on new schema
    $sql = "SELECT user_id, username, password, role FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'SQL Prepare failed: ' . mysqli_error($conn)]);
        exit;
    }
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // e.g., 'ADMIN' or 'CASHIER'

            // Determine redirect path (case-insensitive for safety)
            $upper_role = strtoupper($user['role']);
            $redirect = ($upper_role === 'ADMIN') ? 'admin-dashboard.php' : 'cashier-dashboard.php';

            echo json_encode(['success' => true, 'redirect' => $redirect]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Mwinjiro (Password) ntabwo ariyo. Reba neza niba ari admin123 cyangwa cash123']);
        }
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Username "' . htmlspecialchars($username) . '" ntibwake muri sisitemu. Reba niba amagambo ariyo.']);
    }
    exit;
}
?>
