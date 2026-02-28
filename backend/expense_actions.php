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
        handleGetExpense();
        break;
    case 'POST':
        handlePostExpense();
        break;
    case 'PUT':
        handlePutExpense();
        break;
    case 'DELETE':
        handleDeleteExpense();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetExpense()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $expense_id = $_GET['id'] ?? null;

    if ($expense_id) {
        // Get single expense
        $sql = "SELECT * FROM expense WHERE expense_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $expense_id, $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $expense = mysqli_fetch_assoc($result);

        if ($expense) {
            echo json_encode(['success' => true, 'expense' => $expense]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Expense not found']);
        }
    }
    else {
        // Get all expenses for logged in user
        $sql = "SELECT * FROM expense WHERE user_id = ? ORDER BY expense_date DESC";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $expenses = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $expenses[] = $row;
        }

        echo json_encode(['success' => true, 'expenses' => $expenses]);
    }
}

function handlePostExpense()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $expense_id = $_POST['expense_id'] ?? '';
        if (empty($expense_id)) {
            echo json_encode(['success' => false, 'message' => 'Expense ID is required']);
            return;
        }
        $sql = "DELETE FROM expense WHERE expense_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $expense_id, $user_id);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Expense deleted successfully']);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Delete failed: ' . mysqli_error($conn)]);
        }
        return;
    }

    $expense_id = $_POST['expense_id'] ?? $_GET['id'] ?? null;
    $expense_name = $_POST['expense_name'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $expense_date = $_POST['expense_date'] ?? date('Y-m-d H:i:s');

    // Validation
    if (empty($expense_name) || empty($amount)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }

    if (!is_numeric($amount) || $amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Amount must be a positive number']);
        return;
    }

    if ($expense_id) {
        // UPDATE
        $sql = "UPDATE expense SET expense_name = ?, amount = ?, expense_date = ? WHERE expense_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sdssi", $expense_name, $amount, $expense_date, $expense_id, $user_id);
    }
    else {
        // INSERT
        $sql = "INSERT INTO expense (expense_name, amount, expense_date, user_id) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sdsi", $expense_name, $amount, $expense_date, $user_id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $msg = $expense_id ? 'Expense updated successfully' : 'Expense added successfully';
        echo json_encode(['success' => true, 'message' => $msg, 'expense_id' => $expense_id ?? mysqli_insert_id($conn)]);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Operation failed: ' . mysqli_error($conn)]);
    }
}

function handlePutExpense()
{
    global $conn;

    parse_str(file_get_contents("php://input"), $_PUT);

    $user_id = $_SESSION['user_id'];
    $expense_id = $_GET['id'] ?? '';
    $expense_name = $_PUT['expense_name'] ?? '';
    $amount = $_PUT['amount'] ?? '';
    $expense_date = $_PUT['expense_date'] ?? '';

    // Validation
    if (empty($expense_id) || empty($expense_name) || empty($amount)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }

    if (!is_numeric($amount) || $amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Amount must be a positive number']);
        return;
    }

    // Check if expense belongs to logged in user
    $check_sql = "SELECT user_id FROM expense WHERE expense_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $expense_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $expense = mysqli_fetch_assoc($check_result);

    if (!$expense || $expense['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Expense not found or access denied']);
        return;
    }

    $sql = "UPDATE expense SET expense_name = ?, amount = ?, expense_date = ? WHERE expense_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sdsii", $expense_name, $amount, $expense_date, $expense_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Expense updated successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to update expense: ' . mysqli_error($conn)]);
    }
}

function handleDeleteExpense()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $expense_id = $_GET['id'] ?? '';

    if (empty($expense_id)) {
        echo json_encode(['success' => false, 'message' => 'Expense ID is required']);
        return;
    }

    // Check if expense belongs to logged in user
    $check_sql = "SELECT user_id FROM expense WHERE expense_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $expense_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $expense = mysqli_fetch_assoc($check_result);

    if (!$expense || $expense['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Expense not found or access denied']);
        return;
    }

    $sql = "DELETE FROM expense WHERE expense_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $expense_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Expense deleted successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete expense: ' . mysqli_error($conn)]);
    }
}
?>