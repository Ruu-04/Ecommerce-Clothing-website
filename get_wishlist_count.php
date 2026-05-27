<?php
session_start();
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
    echo json_encode(['count' => 0]);
    exit();
}

// Get user_id from users table using email
$user_email = $_SESSION['customer_email'];
$get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
$run_user = mysqli_query($conn, $get_user);

if ($run_user && mysqli_num_rows($run_user) > 0) {
    $user_row = mysqli_fetch_assoc($run_user);
    $user_id = $user_row['id'];
    
    $count_query = "SELECT COUNT(*) as count FROM wishlist WHERE user_id='$user_id'";
    $result = mysqli_query($conn, $count_query);
    
    if ($result) {
        $count = mysqli_fetch_assoc($result)['count'];
        echo json_encode(['count' => $count]);
    } else {
        echo json_encode(['count' => 0]);
    }
} else {
    echo json_encode(['count' => 0]);
}
?>