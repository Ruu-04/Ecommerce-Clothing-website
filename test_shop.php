<?php
// Simple test script to check shop.php functionality
ob_start();

// Test database connection
$conn = mysqli_connect("localhost","root", "", "clothgpt");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "Database connection: OK<br>";

// Test basic query
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "Products count: " . $row['count'] . "<br>";
} else {
    echo "Query failed: " . mysqli_error($conn) . "<br>";
}

// Test session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
echo "Session status: " . (session_status() == PHP_SESSION_ACTIVE ? "Active" : "Inactive") . "<br>";

// Test basic product query
$get_products = "SELECT * FROM products ORDER BY id DESC LIMIT 3";
$run_products = mysqli_query($conn, $get_products);
if ($run_products) {
    echo "Sample products query: OK<br>";
    echo "Results count: " . mysqli_num_rows($run_products) . "<br>";
} else {
    echo "Products query failed: " . mysqli_error($conn) . "<br>";
}

echo "Test completed successfully!<br>";
echo '<a href="shop.php">Go to Shop Page</a>';
?>