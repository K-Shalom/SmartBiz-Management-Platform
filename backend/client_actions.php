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
        handleGetClient();
        break;
    case 'POST':
        handlePostClient();
        break;
    case 'PUT':
        handlePutClient();
        break;
    case 'DELETE':
        handleDeleteClient();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetClient()
{
    global $conn;

    $client_id = $_GET['id'] ?? null;
    $search = $_GET['search'] ?? '';

    if ($client_id) {
        // Get single client
        $sql = "SELECT * FROM client WHERE client_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $client_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $client = mysqli_fetch_assoc($result);

        if ($client) {
            echo json_encode(['success' => true, 'client' => $client]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Client not found']);
        }
    }
    else if ($search) {
        // Search clients
        $sql = "SELECT * FROM client WHERE 
                full_name LIKE ? OR 
                email LIKE ? OR 
                phone_number LIKE ? 
                ORDER BY full_name";
        $search_term = "%$search%";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $search_term, $search_term, $search_term);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $clients = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $clients[] = $row;
        }

        echo json_encode(['success' => true, 'clients' => $clients]);
    }
    else {
        // Get all clients
        $sql = "SELECT * FROM client ORDER BY full_name";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $clients = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $clients[] = $row;
        }

        echo json_encode(['success' => true, 'clients' => $clients]);
    }
}

function handlePostClient()
{
    global $conn;

    $client_id = $_POST['client_id'] ?? $_GET['id'] ?? null;
    $full_name = $_POST['full_name'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';

    // Validation
    if (empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'Full name is required']);
        return;
    }

    // Check for duplicates (excluding current client if update)
    if (!empty($email)) {
        $check_email_sql = "SELECT client_id FROM client WHERE email = ?" . ($client_id ? " AND client_id != ?" : "");
        $check_stmt = mysqli_prepare($conn, $check_email_sql);
        if ($client_id) {
            mysqli_stmt_bind_param($check_stmt, "si", $email, $client_id);
        }
        else {
            mysqli_stmt_bind_param($check_stmt, "s", $email);
        }
        mysqli_stmt_execute($check_stmt);
        if (mysqli_stmt_get_result($check_stmt)->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }
    }

    if (!empty($phone_number)) {
        $check_phone_sql = "SELECT client_id FROM client WHERE phone_number = ?" . ($client_id ? " AND client_id != ?" : "");
        $check_stmt = mysqli_prepare($conn, $check_phone_sql);
        if ($client_id) {
            mysqli_stmt_bind_param($check_stmt, "si", $phone_number, $client_id);
        }
        else {
            mysqli_stmt_bind_param($check_stmt, "s", $phone_number);
        }
        mysqli_stmt_execute($check_stmt);
        if (mysqli_stmt_get_result($check_stmt)->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Phone number already exists']);
            return;
        }
    }

    if ($client_id) {
        // UPDATE existing client
        $sql = "UPDATE client SET full_name = ?, phone_number = ?, email = ?, address = ? WHERE client_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $phone_number, $email, $address, $client_id);
    }
    else {
        // INSERT new client
        $sql = "INSERT INTO client (full_name, phone_number, email, address) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $full_name, $phone_number, $email, $address);
    }

    if (mysqli_stmt_execute($stmt)) {
        $msg = $client_id ? 'Client updated successfully' : 'Client added successfully';
        $resp = ['success' => true, 'message' => $msg];
        if (!$client_id)
            $resp['client_id'] = mysqli_insert_id($conn);
        echo json_encode($resp);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
}

function handlePutClient()
{
    global $conn;

    parse_str(file_get_contents("php://input"), $_PUT);

    $client_id = $_GET['id'] ?? '';
    $full_name = $_PUT['full_name'] ?? '';
    $phone_number = $_PUT['phone_number'] ?? '';
    $email = $_PUT['email'] ?? '';
    $address = $_PUT['address'] ?? '';

    // Validation
    if (empty($client_id) || empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'Client ID and full name are required']);
        return;
    }

    // Check if client exists
    $check_sql = "SELECT client_id FROM client WHERE client_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $client_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $client = mysqli_fetch_assoc($check_result);

    if (!$client) {
        echo json_encode(['success' => false, 'message' => 'Client not found']);
        return;
    }

    // Check for duplicates (excluding current client)
    if (!empty($email)) {
        $check_email_sql = "SELECT client_id FROM client WHERE email = ? AND client_id != ?";
        $check_stmt = mysqli_prepare($conn, $check_email_sql);
        mysqli_stmt_bind_param($check_stmt, "si", $email, $client_id);
        mysqli_stmt_execute($check_stmt);
        if (mysqli_stmt_get_result($check_stmt)->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }
    }

    if (!empty($phone_number)) {
        $check_phone_sql = "SELECT client_id FROM client WHERE phone_number = ? AND client_id != ?";
        $check_stmt = mysqli_prepare($conn, $check_phone_sql);
        mysqli_stmt_bind_param($check_stmt, "si", $phone_number, $client_id);
        mysqli_stmt_execute($check_stmt);
        if (mysqli_stmt_get_result($check_stmt)->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Phone number already exists']);
            return;
        }
    }

    $sql = "UPDATE client SET full_name = ?, phone_number = ?, email = ?, address = ? WHERE client_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $phone_number, $email, $address, $client_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Client updated successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to update client: ' . mysqli_error($conn)]);
    }
}

function handleDeleteClient()
{
    global $conn;

    $client_id = $_GET['id'] ?? '';

    if (empty($client_id)) {
        echo json_encode(['success' => false, 'message' => 'Client ID is required']);
        return;
    }

    // Check if client exists
    $check_sql = "SELECT client_id FROM client WHERE client_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $client_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $client = mysqli_fetch_assoc($check_result);

    if (!$client) {
        echo json_encode(['success' => false, 'message' => 'Client not found']);
        return;
    }

    // Check if client has sales (prevent deletion if has sales)
    $sales_check_sql = "SELECT COUNT(*) as sales_count FROM sale WHERE client_id = ?";
    $sales_stmt = mysqli_prepare($conn, $sales_check_sql);
    mysqli_stmt_bind_param($sales_stmt, "i", $client_id);
    mysqli_stmt_execute($sales_stmt);
    $sales_result = mysqli_stmt_get_result($sales_stmt);
    $sales_count = mysqli_fetch_assoc($sales_result)['sales_count'];

    if ($sales_count > 0) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete client. Client has ' . $sales_count . ' sales records.']);
        return;
    }

    $sql = "DELETE FROM client WHERE client_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $client_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Client deleted successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete client: ' . mysqli_error($conn)]);
    }
}
?>
