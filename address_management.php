<?php
// address_management.php - AJAX endpoints for address management
session_start();
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
    echo json_encode(['status' => 'error', 'message' => 'Please log in first']);
    exit();
}

// Get user ID
$user_email = $_SESSION['customer_email'];
$get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
$run_user = mysqli_query($conn, $get_user);

if (!$run_user || mysqli_num_rows($run_user) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
    exit();
}

$user_row = mysqli_fetch_assoc($run_user);
$user_id = $user_row['id'];

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'get_addresses':
        $query = "SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $addresses = [];
        while ($row = $result->fetch_assoc()) {
            $addresses[] = $row;
        }
        
        echo json_encode(['status' => 'success', 'addresses' => $addresses]);
        break;
        
    case 'add_address':
        $address_type = $_POST['address_type'] ?? 'home';
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address_line_1 = trim($_POST['address_line_1'] ?? '');
        $address_line_2 = trim($_POST['address_line_2'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $postal_code = trim($_POST['postal_code'] ?? '');
        $country = trim($_POST['country'] ?? 'India');
        $is_default = isset($_POST['is_default']) ? 1 : 0;
        
        // Validation
        if (empty($full_name) || empty($phone) || empty($address_line_1) || empty($city) || empty($state) || empty($postal_code)) {
            echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields']);
            exit();
        }
        
        // If setting as default, unset other default addresses
        if ($is_default) {
            $update_default = "UPDATE user_addresses SET is_default = 0 WHERE user_id = ?";
            $stmt = $conn->prepare($update_default);
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
        }
        
        $query = "INSERT INTO user_addresses (user_id, address_type, full_name, phone, address_line_1, address_line_2, city, state, postal_code, country, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('isssssssssi', $user_id, $address_type, $full_name, $phone, $address_line_1, $address_line_2, $city, $state, $postal_code, $country, $is_default);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Address added successfully', 'address_id' => $conn->insert_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add address']);
        }
        break;
        
    case 'delete_address':
        $address_id = intval($_POST['address_id'] ?? 0);
        
        // Check if address belongs to user
        $check_query = "SELECT id FROM user_addresses WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param('ii', $address_id, $user_id);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Address not found']);
            exit();
        }
        
        $delete_query = "DELETE FROM user_addresses WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param('ii', $address_id, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Address deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete address']);
        }
        break;
        
    case 'set_default':
        $address_id = intval($_POST['address_id'] ?? 0);
        
        // Check if address belongs to user
        $check_query = "SELECT id FROM user_addresses WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param('ii', $address_id, $user_id);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Address not found']);
            exit();
        }
        
        // Unset all default addresses for user
        $update_all = "UPDATE user_addresses SET is_default = 0 WHERE user_id = ?";
        $stmt = $conn->prepare($update_all);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        
        // Set new default
        $update_default = "UPDATE user_addresses SET is_default = 1 WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($update_default);
        $stmt->bind_param('ii', $address_id, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Default address updated']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update default address']);
        }
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}
?>