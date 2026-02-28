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
        handleGetProduct();
        break;
    case 'POST':
        handlePostProduct();
        break;
    case 'PUT':
        handlePutProduct();
        break;
    case 'DELETE':
        handleDeleteProduct();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetProduct()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $product_id = $_GET['id'] ?? null;

    if ($product_id) {
        // Get single product
        $sql = "SELECT p.*, u.full_name as created_by_name 
                FROM product p 
                LEFT JOIN users u ON p.created_by = u.user_id 
                WHERE p.product_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $product_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);

        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
    }
    else {
        // Get all products
        $sql = "SELECT p.*, u.full_name as created_by_name 
                FROM product p 
                LEFT JOIN users u ON p.created_by = u.user_id 
                ORDER BY p.created_at DESC";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $products = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }

        echo json_encode(['success' => true, 'products' => $products]);
    }
}

function handlePostProduct()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'] ?? $_GET['id'] ?? null;
    $product_name = $_POST['product_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $unit_price = $_POST['unit_price'] ?? '';
    $stock_quantity = $_POST['stock_quantity'] ?? '';
    $category = $_POST['category'] ?? 'Other';

    // Validation
    if (empty($product_name) || empty($unit_price) || empty($stock_quantity)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }

    if (!is_numeric($unit_price) || $unit_price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Unit price must be a positive number']);
        return;
    }

    if (!is_numeric($stock_quantity) || $stock_quantity < 0) {
        echo json_encode(['success' => false, 'message' => 'Stock quantity must be a non-negative number']);
        return;
    }

    if ($product_id) {
        // UPDATE existing product
        $sql = "UPDATE product SET product_name = ?, description = ?, unit_price = ?, stock_quantity = ?, category = ? WHERE product_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssdssi", $product_name, $description, $unit_price, $stock_quantity, $category, $product_id);
    }
    else {
        // INSERT new product
        $sql = "INSERT INTO product (product_name, description, unit_price, stock_quantity, created_by, category) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssdiis", $product_name, $description, $unit_price, $stock_quantity, $user_id, $category);
    }

    if (mysqli_stmt_execute($stmt)) {
        $msg = $product_id ? 'Product updated successfully' : 'Product added successfully';
        $resp = ['success' => true, 'message' => $msg];
        if (!$product_id)
            $resp['product_id'] = mysqli_insert_id($conn);
        echo json_encode($resp);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
}

function handlePutProduct()
{
    global $conn;

    parse_str(file_get_contents("php://input"), $_PUT);

    $user_id = $_SESSION['user_id'];
    $product_id = $_GET['id'] ?? '';
    $product_name = $_PUT['product_name'] ?? '';
    $description = $_PUT['description'] ?? '';
    $unit_price = $_PUT['unit_price'] ?? '';
    $stock_quantity = $_PUT['stock_quantity'] ?? '';

    // Validation
    if (empty($product_id) || empty($product_name) || empty($unit_price) || empty($stock_quantity)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }

    if (!is_numeric($unit_price) || $unit_price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Unit price must be a positive number']);
        return;
    }

    if (!is_numeric($stock_quantity) || $stock_quantity < 0) {
        echo json_encode(['success' => false, 'message' => 'Stock quantity must be a non-negative number']);
        return;
    }

    // Check if product exists
    $check_sql = "SELECT product_id FROM product WHERE product_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $product_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $product = mysqli_fetch_assoc($check_result);

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        return;
    }

    $sql = "UPDATE product SET product_name = ?, description = ?, unit_price = ?, stock_quantity = ?, created_by = ? WHERE product_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdiii", $product_name, $description, $unit_price, $stock_quantity, $user_id, $product_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to update product: ' . mysqli_error($conn)]);
    }
}

function handleDeleteProduct()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $product_id = $_GET['id'] ?? '';

    if (empty($product_id)) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
        return;
    }

    // Check if product exists
    $check_sql = "SELECT product_id FROM product WHERE product_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $product_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $product = mysqli_fetch_assoc($check_result);

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        return;
    }

    $sql = "DELETE FROM product WHERE product_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete product: ' . mysqli_error($conn)]);
    }
}
?>
