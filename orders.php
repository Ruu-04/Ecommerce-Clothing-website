<?php

if (isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') {
    global $conn;
    
    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC";
        $run_items = mysqli_query($conn, $get_items);
        
        echo "<div class='cart-table' style='min-height: 150px;'>
        <table>
            <thead style='font-size: larger;'>
                <tr>
                    <th>Order ID</th>
                    <th>Product ID</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>";
        
        if ($run_items && mysqli_num_rows($run_items) > 0) {
            while ($row_items = mysqli_fetch_array($run_items)) {
                $o_id = $row_items['id'];
                $product_id = $row_items['product_id'];
                $size = $row_items['size'];
                $o_qty = $row_items['quantity'];
                $o_price = $row_items['price'];
                $o_date = $row_items['order_date'];

                echo "<tr style='border-bottom: 0.5px solid #ebebeb'>
                    <td class='first-row'>$o_id</td>
                    <td class='first-row'>$product_id</td>
                    <td class='first-row'>$size</td>
                    <td class='first-row'>$o_qty</td>
                    <td class='first-row'>PKR $o_price</td>
                    <td class='first-row'>$o_date</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>No orders found</td></tr>";
        }
        
        echo "</tbody></table></div>";
        
    } else {
        echo "<div class='alert alert-warning'>User not found. Please log in again.</div>";
    }
} else {
    echo "<div class='alert alert-info'>Please log in to view your orders.</div>";
}

?>