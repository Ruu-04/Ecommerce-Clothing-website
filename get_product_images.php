<?php
header('Content-Type: application/json');
include('db.php');

if (!isset($_GET['product_id']) || !isset($_GET['color'])) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$product_id = intval($_GET['product_id']);
$color = mysqli_real_escape_string($conn, $_GET['color']);

// Get color-specific images
$images_query = "SELECT image_path, is_primary FROM product_color_images 
                 WHERE product_id = $product_id AND color = '$color' 
                 ORDER BY is_primary DESC, id ASC";

$images_result = mysqli_query($conn, $images_query);
$images = [];

if ($images_result && mysqli_num_rows($images_result) > 0) {
    while ($row = mysqli_fetch_assoc($images_result)) {
        $images[] = [
            'path' => $row['image_path'],
            'is_primary' => $row['is_primary'] == '1'
        ];
    }
} else {
    // Fallback to main product image if no color-specific images found
    $product_query = "SELECT image FROM products WHERE id = $product_id";
    $product_result = mysqli_query($conn, $product_query);
    
    if ($product_result && mysqli_num_rows($product_result) > 0) {
        $product = mysqli_fetch_assoc($product_result);
        $images[] = [
            'path' => $product['image'],
            'is_primary' => true
        ];
    }
}

echo json_encode(['images' => $images]);
?>
