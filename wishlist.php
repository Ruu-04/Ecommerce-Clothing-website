<?php
$active = "Wishlist";
include("db.php");
include("functions.php");
include("header.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <span>My Wishlist</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="product-shop spad">
    <div class="container">
        <div class="row">
            <?php
            $get_wishlist = "SELECT p.* FROM products p 
                           JOIN wishlist w ON p.id = w.product_id 
                           WHERE w.user_id = $user_id";
            $run_wishlist = mysqli_query($conn, $get_wishlist);
            
            if (mysqli_num_rows($run_wishlist) == 0) {
                echo "<div class='col-12'><div class='alert alert-info'>Your wishlist is empty.</div></div>";
            }

            while ($row = mysqli_fetch_assoc($run_wishlist)) {
                echo "<div class='col-lg-4 col-sm-6 mb-4'>
                    <div class='product-item' style='position:relative;'>
                        <div class='pi-pic' style='max-height:350px;position:relative;'>
                            <img src='{$row['image']}' alt='{$row['title']}'>
                            <button class='wishlist-btn' onclick='removeFromWishlist({$row['id']}, this)' 
                                    style='position:absolute;top:10px;right:10px;background:none;border:none;font-size:1.7rem;color:#e74c3c;'>
                                <i class='fa fa-heart'></i>
                            </button>
                            <button class='add-cart-btn' onclick='addToCart({$row['id']})' 
                                    style='position:absolute;bottom:10px;right:10px;background:#fe4231;border:none;font-size:1.3rem;color:white;padding:6px 12px;border-radius:20px;'>
                                <i class='fa fa-shopping-cart'></i>
                            </button>
                            <a href='product.php?product_id={$row['id']}' class='view-details-btn' 
                               style='position:absolute;bottom:10px;left:10px;background:#fff;border:none;font-size:1rem;color:#fe4231;padding:6px 12px;border-radius:20px;text-decoration:none;font-weight:bold;'>
                                View Details
                            </a>
                        </div>
                        <div class='pi-text'>
                            <div class='catagory-name'>{$row['category']}</div>
                            <a href='product.php?product_id={$row['id']}'>
                                <h5>{$row['title']}</h5>
                            </a>
                            <div class='product-price'>
                                ₹{$row['price']}
                            </div>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>
</section>

<script>
function updateWishlistCount() {
    // Update wishlist count in header using dedicated endpoint
    fetch('get_wishlist_count.php')
        .then(res => res.json())
        .then(data => {
            let wishlistCountElement = document.getElementById('wishlist-count');
            if (wishlistCountElement) {
                wishlistCountElement.textContent = data.count;
            }
        })
        .catch(err => console.error('Wishlist count update failed:', err));
}

function removeFromWishlist(pid, btn) {
    fetch('wishlist_toggle.php?product_id=' + pid)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'removed') {
                btn.closest('.col-lg-4').remove();
                updateWishlistCount(); // Update counter
                if (document.querySelectorAll('.product-item').length === 0) {
                    location.reload();
                }
            }
        });
}
</script>

<?php include('footer.php'); ?>
