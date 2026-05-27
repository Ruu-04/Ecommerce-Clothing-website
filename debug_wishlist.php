<?php
session_start();
require_once 'db.php';

echo "<h2>Wishlist Debug Information</h2>";

// Check session state
echo "<h3>Session Information:</h3>";
echo "customer_email: " . (isset($_SESSION['customer_email']) ? $_SESSION['customer_email'] : 'Not set') . "<br>";
echo "user_id: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not set') . "<br>";

if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
    echo "<p style='color:red;'>User is not logged in!</p>";
    exit();
}

// Get user info
$user_email = $_SESSION['customer_email'];
echo "<h3>User Query:</h3>";
$get_user = "SELECT id, username, email FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
echo "Query: " . $get_user . "<br>";
$run_user = mysqli_query($conn, $get_user);

if ($run_user && mysqli_num_rows($run_user) > 0) {
    $user_row = mysqli_fetch_assoc($run_user);
    echo "User found:<br>";
    echo "ID: " . $user_row['id'] . "<br>";
    echo "Username: " . $user_row['username'] . "<br>";
    echo "Email: " . $user_row['email'] . "<br>";
    
    $user_id = $user_row['id'];
    
    // Check wishlist
    echo "<h3>Wishlist Query:</h3>";
    $count_query = "SELECT COUNT(*) as count FROM wishlist WHERE user_id='$user_id'";
    echo "Query: " . $count_query . "<br>";
    $result = mysqli_query($conn, $count_query);
    
    if ($result) {
        $count = mysqli_fetch_assoc($result)['count'];
        echo "Wishlist count: " . $count . "<br>";
        
        // Show actual wishlist items
        $items_query = "SELECT w.*, p.title FROM wishlist w LEFT JOIN products p ON w.product_id = p.id WHERE w.user_id='$user_id'";
        echo "<h3>Wishlist Items:</h3>";
        echo "Query: " . $items_query . "<br>";
        $items_result = mysqli_query($conn, $items_query);
        
        if ($items_result && mysqli_num_rows($items_result) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>User ID</th><th>Product ID</th><th>Product Title</th></tr>";
            while ($item = mysqli_fetch_assoc($items_result)) {
                echo "<tr>";
                echo "<td>" . $item['id'] . "</td>";
                echo "<td>" . $item['user_id'] . "</td>";
                echo "<td>" . $item['product_id'] . "</td>";
                echo "<td>" . ($item['title'] ? $item['title'] : 'Product not found') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No wishlist items found for this user.<br>";
        }
    } else {
        echo "Query failed: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "User not found with email: " . $user_email . "<br>";
    echo "Query error: " . mysqli_error($conn) . "<br>";
}

// Check if users table has the expected structure
echo "<h3>Users Table Structure:</h3>";
$structure_query = "DESCRIBE users";
$structure_result = mysqli_query($conn, $structure_query);
if ($structure_result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($field = mysqli_fetch_assoc($structure_result)) {
        echo "<tr>";
        echo "<td>" . $field['Field'] . "</td>";
        echo "<td>" . $field['Type'] . "</td>";
        echo "<td>" . $field['Null'] . "</td>";
        echo "<td>" . $field['Key'] . "</td>";
        echo "<td>" . $field['Default'] . "</td>";
        echo "<td>" . $field['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check wishlist table structure
echo "<h3>Wishlist Table Structure:</h3>";
$wishlist_structure_query = "DESCRIBE wishlist";
$wishlist_structure_result = mysqli_query($conn, $wishlist_structure_query);
if ($wishlist_structure_result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($field = mysqli_fetch_assoc($wishlist_structure_result)) {
        echo "<tr>";
        echo "<td>" . $field['Field'] . "</td>";
        echo "<td>" . $field['Type'] . "</td>";
        echo "<td>" . $field['Null'] . "</td>";
        echo "<td>" . $field['Key'] . "</td>";
        echo "<td>" . $field['Default'] . "</td>";
        echo "<td>" . $field['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Wishlist table query failed: " . mysqli_error($conn) . "<br>";
}
?>