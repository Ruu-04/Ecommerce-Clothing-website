
<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Shopping Cart";
include("db.php");
include("functions.php");

// Ensure session is started after output buffering
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}

// AJAX: Add to cart
if (isset($_GET['add_cart'])) {
    $pid = intval($_GET['add_cart']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    if ($user_id) {
        $qty = 1;
        $size = '';
        $colour = '';
        $check = mysqli_query($conn, "SELECT id FROM cart WHERE user_id=$user_id AND product_id=$pid");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, qty, size, colour) VALUES ($user_id, $pid, $qty, '$size', '$colour')");
            echo json_encode(['status'=>'added']);
        } else {
            echo json_encode(['status'=>'exists']);
        }
    } else {
        echo json_encode(['status'=>'login']);
    }
    exit;
}

// AJAX: View cart
if (isset($_GET['view_cart'])) {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $result = mysqli_query($conn, "SELECT c.id, p.title, p.image, c.qty, p.price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=$user_id");
    $total = 0;
    echo '<h5>Your Cart</h5>';
    echo '<table class="table table-sm">';
    echo '<tr><th>Image</th><th>Product</th><th>Qty</th><th>Price</th><th></th></tr>';
    while ($row = mysqli_fetch_assoc($result)) {
        $subtotal = $row['qty'] * $row['price'];
        $total += $subtotal;
        echo '<tr>';
        echo '<td><img src="' . $row['image'] . '" style="max-width:50px;"></td>';
        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
        echo '<td>' . $row['qty'] . '</td>';
        echo '<td>₹' . $subtotal . '</td>';
        echo '<td><button class="btn btn-danger btn-sm" onclick="removeFromCart(' . $row['id'] . ')"><i class="fa fa-trash"></i></button></td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<div class="text-end"><b>Total: ₹' . $total . '</b></div>';
    echo '<a href="check-out.php" class="btn btn-success w-100 mt-2">Proceed to Payment</a>';
    exit;
}

// AJAX: Remove from cart
if (isset($_GET['remove_cart'])) {
    $cart_id = intval($_GET['remove_cart']);
    mysqli_query($conn, "DELETE FROM cart WHERE id=$cart_id");
    echo json_encode(['status'=>'removed']);
    exit;
}

include('header.php');
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <a href="shop.php">Shop</a>
                    <span>Shopping Cart</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section Begin -->

<!-- Shopping Cart Section Begin -->
<section class="shopping-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cart-table" style="min-height: 150px;">
                    <table>
                        <tbody>
                            <?php cart_items(); ?>
                        </tbody>

                    </table>

                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="cart-buttons">

                            <a href="shop.php" class="primary-btn continue-shop">Continue shopping</a>
                            <a href="shopping-cart.php?upd=" class="primary-btn up-cart">Update cart</a>
                        </div>

                    </div>
                    <div class="col-lg-4 offset-lg-4">
                        <div class="proceed-checkout">
                            <ul>
                                <li class="subtotal">Subtotal <span><?php total_price() ?></span></li>
                                <li class="cart-total">Total <span><?php total_price() ?></span></li>
                            </ul>
                            <a href="check-out.php" class="proceed-btn">PROCEED TO CHECK OUT</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shopping Cart Section End -->

<?php
include('footer.php');
?>

<script>
// Hide preloader after page loads
window.addEventListener('load', function() {
    const preloader = document.getElementById('preload');
    if (preloader) {
        preloader.style.display = 'none';
    }
});

// Timeout fallback to hide preloader
setTimeout(function() {
    const preloader = document.getElementById('preload');
    if (preloader) {
        preloader.style.display = 'none';
    }
}, 5000); // Hide after 5 seconds maximum
</script>


</body>

</html>


<?php

if (isset($_GET['del'])) {
    $p_id = intval($_GET['del']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    
    if ($user_id > 0) {
        $query = "DELETE FROM cart WHERE product_id='$p_id' AND user_id='$user_id'";
        $run_query = mysqli_query($conn, $query);
        
        if ($run_query) {
            echo "<script>alert('Item removed from cart.');</script>";
        }
    }
    echo "<script>window.open('shopping-cart.php','_self')</script>";
}

if (isset($_GET['upd'])) {
    echo "<script>window.open('shopping-cart.php','_self')</script>";
}

?>