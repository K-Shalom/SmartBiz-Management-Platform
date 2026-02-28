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
        handleGetSale();
        break;
    case 'POST':
        handlePostSale();
        break;
    case 'PUT':
        handlePutSale();
        break;
    case 'DELETE':
        handleDeleteSale();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetSale() {
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $sale_id = $_GET['id'] ?? null;
    $start_date = $_GET['start_date'] ?? null;
    $end_date = $_GET['end_date'] ?? null;
    
    if ($sale_id) {
        // Get single sale with details
        $sql = "SELECT s.*, c.full_name as client_name, u.full_name as user_name 
                FROM sale s 
                LEFT JOIN client c ON s.client_id = c.client_id 
                LEFT JOIN users u ON s.user_id = u.user_id 
                WHERE s.sale_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $sale_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $sale = mysqli_fetch_assoc($result);
        
        if ($sale) {
            // Get sale details
            $detail_sql = "SELECT sd.*, p.product_name, s.service_name 
                         FROM sale_detail sd 
                         LEFT JOIN product p ON sd.product_id = p.product_id 
                         LEFT JOIN service s ON sd.service_id = s.service_id 
                         WHERE sd.sale_id = ?";
            $detail_stmt = mysqli_prepare($conn, $detail_sql);
            mysqli_stmt_bind_param($detail_stmt, "i", $sale_id);
            mysqli_stmt_execute($detail_stmt);
            $detail_result = mysqli_stmt_get_result($detail_stmt);
            $details = [];
            
            while ($row = mysqli_fetch_assoc($detail_result)) {
                $details[] = $row;
            }
            
            $sale['details'] = $details;
            echo json_encode(['success' => true, 'sale' => $sale]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Sale not found']);
        }
    } else {
        // Get all sales with filtering
        $sql = "SELECT s.*, c.full_name as client_name, u.full_name as user_name 
                FROM sale s 
                LEFT JOIN client c ON s.client_id = c.client_id 
                LEFT JOIN users u ON s.user_id = u.user_id 
                WHERE 1=1";
        
        $params = [];
        $types = "";
        
        if ($start_date) {
            $sql .= " AND s.sale_date >= ?";
            $params[] = $start_date;
            $types .= "s";
        }
        
        if ($end_date) {
            $sql .= " AND s.sale_date <= ?";
            $params[] = $end_date;
            $types .= "s";
        }
        
        $sql .= " ORDER BY s.sale_date DESC";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $sales = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $sales[] = $row;
        }
        
        echo json_encode(['success' => true, 'sales' => $sales]);
    }
}

function handlePostSale() {
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $client_id = $_POST['client_id'] ?? '';
    $total_amount = $_POST['total_amount'] ?? '';
    $discount = $_POST['discount'] ?? 0;
    $final_amount = $_POST['final_amount'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $items = json_decode($_POST['items'] ?? '[]', true);
    
    // Validation
    if (empty($client_id) || empty($final_amount) || empty($payment_method) || empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }
    
    if (!is_numeric($final_amount) || $final_amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Final amount must be a positive number']);
        return;
    }
    
    // Check if client exists
    $client_check_sql = "SELECT client_id FROM client WHERE client_id = ?";
    $client_stmt = mysqli_prepare($conn, $client_check_sql);
    mysqli_stmt_bind_param($client_stmt, "i", $client_id);
    mysqli_stmt_execute($client_stmt);
    if (!mysqli_stmt_get_result($client_stmt)->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Client not found']);
        return;
    }
    
    // Generate unique invoice number
    $invoice_no = 'INV-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insert sale
        $sale_sql = "INSERT INTO sale (invoice_no, client_id, user_id, total_amount, discount, final_amount, payment_method) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
        $sale_stmt = mysqli_prepare($conn, $sale_sql);
        mysqli_stmt_bind_param($sale_stmt, "siiddss", $invoice_no, $client_id, $user_id, $total_amount, $discount, $final_amount, $payment_method);
        
        if (!mysqli_stmt_execute($sale_stmt)) {
            throw new Exception("Failed to create sale: " . mysqli_error($conn));
        }
        
        $sale_id = mysqli_insert_id($conn);
        
        // Insert sale details
        foreach ($items as $item) {
            $item_type = $item['type'] ?? 'product'; // 'product' or 'service'
            $item_id = $item['id'] ?? '';
            $quantity = $item['quantity'] ?? 1;
            $unit_price = $item['unit_price'] ?? 0;
            $subtotal = $quantity * $unit_price;
            
            if ($item_type === 'product') {
                $detail_sql = "INSERT INTO sale_detail (sale_id, product_id, quantity, unit_price, subtotal) 
                              VALUES (?, ?, ?, ?, ?)";
                $detail_stmt = mysqli_prepare($conn, $detail_sql);
                mysqli_stmt_bind_param($detail_stmt, "iiidd", $sale_id, $item_id, $quantity, $unit_price, $subtotal);
                
                if (!mysqli_stmt_execute($detail_stmt)) {
                    throw new Exception("Failed to insert product detail: " . mysqli_error($conn));
                }
                
                // Update product stock
                $stock_sql = "UPDATE product SET stock_quantity = stock_quantity - ? WHERE product_id = ? AND stock_quantity >= ?";
                $stock_stmt = mysqli_prepare($conn, $stock_sql);
                mysqli_stmt_bind_param($stock_stmt, "iii", $quantity, $item_id, $quantity);
                
                if (!mysqli_stmt_execute($stock_stmt)) {
                    throw new Exception("Failed to update product stock: " . mysqli_error($conn));
                }
                
                if (mysqli_affected_rows($conn) === 0) {
                    throw new Exception("Insufficient stock for product");
                }
            } else {
                $detail_sql = "INSERT INTO sale_detail (sale_id, service_id, quantity, unit_price, subtotal) 
                              VALUES (?, ?, ?, ?, ?)";
                $detail_stmt = mysqli_prepare($conn, $detail_sql);
                mysqli_stmt_bind_param($detail_stmt, "iiidd", $sale_id, $item_id, $quantity, $unit_price, $subtotal);
                
                if (!mysqli_stmt_execute($detail_stmt)) {
                    throw new Exception("Failed to insert service detail: " . mysqli_error($conn));
                }
            }
        }
        
        mysqli_commit($conn);
        echo json_encode(['success' => true, 'message' => 'Sale created successfully', 'sale_id' => $sale_id, 'invoice_no' => $invoice_no]);
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handlePutSale() {
    global $conn;
    
    parse_str(file_get_contents("php://input"), $_PUT);
    
    $user_id = $_SESSION['user_id'];
    $sale_id = $_GET['id'] ?? '';
    $client_id = $_PUT['client_id'] ?? '';
    $total_amount = $_PUT['total_amount'] ?? '';
    $discount = $_PUT['discount'] ?? 0;
    $final_amount = $_PUT['final_amount'] ?? '';
    $payment_method = $_PUT['payment_method'] ?? '';
    
    // Validation
    if (empty($sale_id) || empty($client_id) || empty($final_amount) || empty($payment_method)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        return;
    }
    
    // Check if sale exists and belongs to user
    $check_sql = "SELECT user_id FROM sale WHERE sale_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $sale_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $sale = mysqli_fetch_assoc($check_result);
    
    if (!$sale || $sale['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Sale not found or access denied']);
        return;
    }
    
    $sql = "UPDATE sale SET client_id = ?, total_amount = ?, discount = ?, final_amount = ?, payment_method = ? 
             WHERE sale_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iddssii", $client_id, $total_amount, $discount, $final_amount, $payment_method, $sale_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Sale updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update sale: ' . mysqli_error($conn)]);
    }
}

function handleDeleteSale() {
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $sale_id = $_GET['id'] ?? '';
    
    if (empty($sale_id)) {
        echo json_encode(['success' => false, 'message' => 'Sale ID is required']);
        return;
    }
    
    // Check if sale exists and belongs to user
    $check_sql = "SELECT user_id FROM sale WHERE sale_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $sale_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $sale = mysqli_fetch_assoc($check_result);
    
    if (!$sale || $sale['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Sale not found or access denied']);
        return;
    }
    
    // Start transaction to restore stock
    mysqli_begin_transaction($conn);
    
    try {
        // Get sale details to restore stock
        $detail_sql = "SELECT product_id, quantity FROM sale_detail WHERE sale_id = ? AND product_id IS NOT NULL";
        $detail_stmt = mysqli_prepare($conn, $detail_sql);
        mysqli_stmt_bind_param($detail_stmt, "i", $sale_id);
        mysqli_stmt_execute($detail_stmt);
        $detail_result = mysqli_stmt_get_result($detail_stmt);
        
        while ($detail = mysqli_fetch_assoc($detail_result)) {
            // Restore product stock
            $stock_sql = "UPDATE product SET stock_quantity = stock_quantity + ? WHERE product_id = ?";
            $stock_stmt = mysqli_prepare($conn, $stock_sql);
            mysqli_stmt_bind_param($stock_stmt, "ii", $detail['quantity'], $detail['product_id']);
            
            if (!mysqli_stmt_execute($stock_stmt)) {
                throw new Exception("Failed to restore product stock: " . mysqli_error($conn));
            }
        }
        
        // Delete sale details
        $delete_detail_sql = "DELETE FROM sale_detail WHERE sale_id = ?";
        $delete_detail_stmt = mysqli_prepare($conn, $delete_detail_sql);
        mysqli_stmt_bind_param($delete_detail_stmt, "i", $sale_id);
        
        if (!mysqli_stmt_execute($delete_detail_stmt)) {
            throw new Exception("Failed to delete sale details: " . mysqli_error($conn));
        }
        
        // Delete sale
        $delete_sql = "DELETE FROM sale WHERE sale_id = ? AND user_id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "ii", $sale_id, $user_id);
        
        if (!mysqli_stmt_execute($delete_stmt)) {
            throw new Exception("Failed to delete sale: " . mysqli_error($conn));
        }
        
        mysqli_commit($conn);
        echo json_encode(['success' => true, 'message' => 'Sale deleted successfully']);
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>
