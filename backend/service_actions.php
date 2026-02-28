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

switch ($method) {
    case 'GET':
        handleGetService();
        break;
    case 'POST':
        handlePostService();
        break;
    case 'DELETE':
        handleDeleteService();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        break;
}

function handleGetService()
{
    global $conn;

    $service_id = $_GET['id'] ?? null;

    if ($service_id) {
        $sql = "SELECT s.*, u.full_name as created_by_name 
                FROM service s 
                LEFT JOIN users u ON s.created_by = u.user_id 
                WHERE s.service_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $service_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $service = mysqli_fetch_assoc($result);

        if ($service) {
            echo json_encode(['success' => true, 'service' => $service]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Service not found']);
        }
    }
    else {
        $sql = "SELECT s.*, u.full_name as created_by_name 
                FROM service s 
                LEFT JOIN users u ON s.created_by = u.user_id 
                ORDER BY s.created_at DESC";
        $result = mysqli_query($conn, $sql);
        $services = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $services[] = $row;
        }

        echo json_encode(['success' => true, 'services' => $services]);
    }
}

function handlePostService()
{
    global $conn;

    $user_id = $_SESSION['user_id'];
    $service_id = $_POST['service_id'] ?? null;
    $service_name = $_POST['service_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $service_price = $_POST['service_price'] ?? '';
    $category = $_POST['category'] ?? 'General';
    $unit = $_POST['unit'] ?? 'per service';
    $is_available = isset($_POST['is_available']) ? ($_POST['is_available'] === 'true' || $_POST['is_available'] === '1') : true;
    $icon = $_POST['icon'] ?? 'bi-wrench-adjustable';

    if (empty($service_name) || empty($service_price)) {
        echo json_encode(['success' => false, 'message' => 'Service name and price are required']);
        return;
    }

    if ($service_id) {
        $sql = "UPDATE service SET service_name = ?, description = ?, service_price = ?, category = ?, unit = ?, is_available = ?, icon = ? WHERE service_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        $is_avail_int = $is_available ? 1 : 0;
        mysqli_stmt_bind_param($stmt, "ssdssisi", $service_name, $description, $service_price, $category, $unit, $is_avail_int, $icon, $service_id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Service updated successfully']);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Failed to update service: ' . mysqli_error($conn)]);
        }
    }
    else {
        $sql = "INSERT INTO service (service_name, description, service_price, created_by, category, unit, is_available, icon) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        $is_avail_int = $is_available ? 1 : 0;
        mysqli_stmt_bind_param($stmt, "ssdissis", $service_name, $description, $service_price, $user_id, $category, $unit, $is_avail_int, $icon);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Service added successfully', 'service_id' => mysqli_insert_id($conn)]);
        }
        else {
            echo json_encode(['success' => false, 'message' => 'Failed to add service: ' . mysqli_error($conn)]);
        }
    }
}

function handleDeleteService()
{
    global $conn;

    $service_id = $_GET['id'] ?? '';

    if (empty($service_id)) {
        echo json_encode(['success' => false, 'message' => 'Service ID is required']);
        return;
    }

    $sql = "DELETE FROM service WHERE service_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $service_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Service deleted successfully']);
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete service: ' . mysqli_error($conn)]);
    }
}
?>
