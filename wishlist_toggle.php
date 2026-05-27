<?php
// wishlist_toggle.php
session_start();
header('Content-Type: application/json');
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','msg'=>'Not logged in']);
    exit();
}
$user_id = $_SESSION['user_id'];
$product_id = intval($_GET['product_id'] ?? 0);
if (!$product_id) {
    echo json_encode(['status'=>'error','msg'=>'Invalid product']);
    exit();
}
$res = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
if (mysqli_num_rows($res)) {
    // Remove from wishlist
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
    echo json_encode(['status'=>'removed']);
} else {
    // Add to wishlist
    mysqli_query($conn, "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)");
    echo json_encode(['status'=>'added']);
}
