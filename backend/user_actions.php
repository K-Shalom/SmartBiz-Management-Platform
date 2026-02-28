<?php
header('Content-Type: application/json');
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Access denied. Please login first.']);
    exit;
}

// Only Admin can manage users
if (strtoupper($_SESSION['role']) !== 'ADMIN') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin role required.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGetUsers();
        break;
    case 'POST':
        handlePostUser();
        break;
    case 'DELETE':
        handleDeleteUser();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetUsers()
{
    global $conn;

    $id = $_GET['id'] ?? null;

    if ($id) {
        $sql = "SELECT user_id, full_name, username, email, role, created_at FROM users WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user) {
            echo json_encode(['success' => true, 'user' => $user]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    }
    else {
        $sql = "SELECT user_id, full_name, username, email, role, created_at FROM users ORDER BY created_at DESC";
        $result = mysqli_query($conn, $sql);
        $users = [];

        while ($row = mysqli_fetch_assoc($result)) {
            // Add extra fields for frontend compatibility
            $names = explode(' ', $row['full_name'], 2);
            $row['first'] = $names[0] ?? '';
            $row['last'] = $names[1] ?? '';
            $row['status'] = 'Active'; // For now, the schema doesn't have a status column

            // Count sales for this user
            $sales_sql = "SELECT COUNT(*) as count FROM sale WHERE user_id = " . $row['user_id'];
            $sales_res = mysqli_query($conn, $sales_sql);
            $sales_row = mysqli_fetch_assoc($sales_res);
            $row['sales'] = $sales_row['count'] ?? 0;

            $users[] = $row;
        }

        echo json_encode(['success' => true, 'users' => $users]);
    }
}

function handlePostUser()
{
    global $conn;

    $user_id = $_POST['user_id'] ?? null;
    $first = $_POST['first'] ?? '';
    $last = $_POST['last'] ?? '';
    $full_name = trim($first . ' ' . $last);
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'CASHIER';

    if (empty($full_name) || empty($username) || (empty($user_id) && empty($password))) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }

    if ($user_id) {
        // Update user
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET full_name = ?, username = ?, email = ?, password = ?, role = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssi", $full_name, $username, $email, $hashed, $role, $user_id);
        }
        else {
            $sql = "UPDATE users SET full_name = ?, username = ?, email = ?, role = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $username, $email, $role, $user_id);
        }

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user: ' . mysqli_error($conn)]);
        }
    }
    else {
        // Insert user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $full_name, $username, $email, $hashed, $role);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'User created successfully', 'user_id' => mysqli_insert_id($conn)]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Failed to create user: ' . mysqli_error($conn)]);
        }
    }
}

function handleDeleteUser()
{
    global $conn;

    $id = $_GET['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'User ID is required']);
        return;
    }

    // Prevent deleting self
    if ($id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
        return;
    }

    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete user: ' . mysqli_error($conn)]);
    }
}
?>
