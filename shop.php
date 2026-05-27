<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Shop";
include("db.php");
include_once("functions.php");
include("header.php");
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <a href="shop.php">Shop</a>

                    <?php
                    if (isset($_GET['p_cat_id'])) {
                        $p_cat_id = mysqli_real_escape_string($conn, $_GET['p_cat_id']);
                        $get_p_cat = "select * from product_categories where p_cat_id='$p_cat_id'";
                        $run_p_cat = mysqli_query($conn, $get_p_cat);
                        
                        if ($run_p_cat && mysqli_num_rows($run_p_cat) > 0) {
                            $row_p_cat = mysqli_fetch_array($run_p_cat);
                            $p_cat_title = $row_p_cat['p_cat_title'];
                            echo "  <span>$p_cat_title</span> ";
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>


<!-- Product Shop Section Begin -->
<section class="product-shop spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-12 produts-sidebar-filter">
                <div class="filter-widget">
                    <h4 class="fw-title">Categories</h4>
                    <ul class="filter-catagories">
                        <?php getCat(); ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9 col-md-8 col-sm-12">
                <?php
                // Initialize variables first to avoid undefined variable errors
                $category_filter = '';
                $filter_title = 'All Products';
                
                // Handle different filter types
                if (isset($_GET['color'])) {
                    $color = mysqli_real_escape_string($conn, $_GET['color']);
                    $category_filter = "WHERE colours LIKE '%$color%'";
                    $filter_title = 'Color: ' . htmlspecialchars($color);
                    if (isset($_GET['navratri']) && $_GET['navratri'] == 'true') {
                        $filter_title = 'Nine Hues of Navratri - ' . htmlspecialchars($color) . ' Collection';
                    }
                } elseif (isset($_GET['category'])) {
                    $cat = $_GET['category'];
                    $category_filter = "WHERE category='" . mysqli_real_escape_string($conn, $cat) . "'";
                    $filter_title = 'Category: ' . htmlspecialchars($cat);
                } elseif (isset($_GET['main_category'])) {
                    $main_cat_id = intval($_GET['main_category']);
                    $category_filter = "WHERE main_category_id=$main_cat_id";
                    // Get main category name
                    $main_cat_query = mysqli_query($conn, "SELECT name FROM main_categories WHERE id=$main_cat_id");
                    if ($main_cat_query && mysqli_num_rows($main_cat_query) > 0) {
                        $main_cat_row = mysqli_fetch_assoc($main_cat_query);
                        $filter_title = 'Category: ' . htmlspecialchars($main_cat_row['name']);
                    }
                } elseif (isset($_GET['subcategory'])) {
                    $subcat_id = intval($_GET['subcategory']);
                    $category_filter = "WHERE subcategory_id=$subcat_id";
                    // Get subcategory name
                    $subcat_query = mysqli_query($conn, "SELECT name FROM subcategories WHERE id=$subcat_id");
                    if ($subcat_query && mysqli_num_rows($subcat_query) > 0) {
                        $subcat_row = mysqli_fetch_assoc($subcat_query);
                        $filter_title = 'Subcategory: ' . htmlspecialchars($subcat_row['name']);
                    }
                }
                ?>
                
                <!-- Filter Header -->
                <div class="row mb-3">
                    <div class="col-12">
                        <?php if (isset($_GET['navratri']) && $_GET['navratri'] == 'true'): ?>
                        <!-- Special Navratri Header -->
                        <div class="navratri-filter-header" style="background: linear-gradient(135deg, #ff6b6b, #ffd93d); padding: 20px; border-radius: 15px; color: white; text-align: center; margin-bottom: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                            <h3 style="margin: 0; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                                <i class="fa fa-star"></i> <?php echo $filter_title; ?> <i class="fa fa-star"></i>
                            </h3>
                            <p style="margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">
                                Celebrate the festival with our curated collection
                            </p>
                            <div style="margin-top: 15px;">
                                <a href="shop.php" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid rgba(255,255,255,0.3); padding: 8px 20px; border-radius: 25px; text-decoration: none; transition: all 0.3s ease;">
                                    <i class="fa fa-arrow-left"></i> Back to All Products
                                </a>
                                <a href="index.php#navratri-section" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid rgba(255,255,255,0.3); padding: 8px 20px; border-radius: 25px; text-decoration: none; margin-left: 10px; transition: all 0.3s ease;">
                                    <i class="fa fa-palette"></i> Browse Other Colors
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- Regular Filter Header -->
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="filter-title"><?php echo $filter_title; ?></h4>
                            <?php if ($category_filter): ?>
                                <a href="shop.php" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa fa-times"></i> Clear Filter
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="row">
                <?php
                // Check database connection
                if (!$conn) {
                    echo "<div class='col-12'><div class='alert alert-danger'>Database connection failed.</div></div>";
                } else {
                    $per_page = 9;
                    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                    $start_from = ($page - 1) * $per_page;
                    
                    $get_products = "SELECT * FROM products $category_filter ORDER BY id DESC LIMIT $start_from, $per_page";
                    $run_products = mysqli_query($conn, $get_products);
                    
                    if (!$run_products) {
                        echo "<div class='col-12'><div class='alert alert-danger'>Query failed: " . mysqli_error($conn) . "</div></div>";
                    } else {
                        if (mysqli_num_rows($run_products) == 0) {
                            echo "<div class='col-12'><div class='alert alert-warning'>No products found.</div></div>";
                        }
                        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
                        while ($row = mysqli_fetch_assoc($run_products)) {
                            $in_wishlist = false;
                            if ($user_id) {
                                $pid = $row['id'];
                                $wres = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id=$user_id AND product_id=$pid");
                                $in_wishlist = mysqli_num_rows($wres) > 0;
                            }
                            echo "<div class='col-lg-4 col-sm-6 mb-4'>
                                <div class='product-item' style='position:relative;'>
                                    <div class='pi-pic' style='max-height:350px;position:relative;'>
                                        <img src='{$row['image']}' alt='{$row['title']}'>
                                        <button class='wishlist-btn' onclick='toggleWishlist({$row['id']}, this)' style='position:absolute;top:10px;right:10px;background:none;border:none;font-size:1.7rem;color: ".($in_wishlist?'#e74c3c':'#bbb').";'>
                                            <i class='fa fa-heart'></i>
                                        </button>
                                        <button class='add-cart-btn' onclick='addToCart({$row['id']})' style='position:absolute;bottom:10px;right:10px;background:#fe4231;border:none;font-size:1.3rem;color:white;padding:6px 12px;border-radius:20px;'>
                                            <i class='fa fa-shopping-cart'></i>
                                        </button>
                                        <a href='product.php?product_id={$row['id']}' class='view-details-btn' style='position:absolute;bottom:10px;left:10px;background:#fff;border:none;font-size:1rem;color:#fe4231;padding:6px 12px;border-radius:20px;text-decoration:none;font-weight:bold;'>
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
                    } // Close the else block
                } // Close the database connection check
                ?>
            </div>
            </div>
        </div>
    </div>
</section>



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

function toggleWishlist(pid, btn) {
    // Prevent multiple rapid clicks
    if (btn.disabled) return;
    btn.disabled = true;
    
    fetch('wishlist_toggle.php?product_id=' + pid, {
        method: 'GET',
        headers: {
            'Cache-Control': 'no-cache',
        }
    })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'login') {
                alert('Please log in to use wishlist.');
                window.location.href = 'login.php';
                return;
            }
            if (data.status === 'added') {
                btn.style.color = '#e74c3c';
                btn.classList.add('heart-animate');
                updateWishlistCount();
            } else {
                btn.style.color = '#bbb';
                btn.classList.remove('heart-animate');
                updateWishlistCount();
            }
        })
        .catch(err => {
            console.error('Wishlist toggle failed:', err);
            alert('Error updating wishlist.');
        })
        .finally(() => {
            btn.disabled = false;
        });
}

function addToCart(pid) {
    fetch('shopping-cart.php?add_cart=' + pid, {
        method: 'GET',
        headers: {
            'Cache-Control': 'no-cache',
        }
    })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'login') {
                alert('Please log in to add to cart.');
                window.location.href = 'login.php';
                return;
            }
            if (data.status === 'added') {
                showCartModal();
                setTimeout(updateCartCount, 500);
            } else if (data.status === 'exists') {
                showCartModal();
            } else {
                alert('Could not add to cart.');
            }
        })
        .catch(err => {
            console.error('Add to cart failed:', err);
            alert('Error adding to cart.');
        });
}

function updateCartCount() {
    // Prevent infinite loops by adding a flag
    if (window.updatingCart) return;
    window.updatingCart = true;
    
    fetch('shopping-cart.php?view_cart=1')
        .then(res => res.text())
        .then(html => {
            let count = (html.match(/<tr>/g) || []).length - 1;
            let cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = count > 0 ? count : 0;
            }
        })
        .catch(err => console.error('Cart count update failed:', err))
        .finally(() => {
            window.updatingCart = false;
        });
}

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

window.addEventListener('DOMContentLoaded', function() {
    // Only update cart count once on page load
    setTimeout(updateCartCount, 1000);
});

function showCartModal() {
    fetch('shopping-cart.php?view_cart=1')
        .then(res => res.text())
        .then(html => {
            let modal = document.getElementById('cartModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'cartModal';
                modal.style.position = 'fixed';
                modal.style.top = '50px';
                modal.style.right = '50px';
                modal.style.background = '#fff';
                modal.style.border = '1px solid #ccc';
                modal.style.zIndex = 9999;
                modal.style.padding = '20px';
                modal.style.boxShadow = '0 0 20px #aaa';
                modal.innerHTML = html + '<br><button onclick="document.getElementById(\'cartModal\').remove()" class="btn btn-danger btn-sm">Close</button>';
                document.body.appendChild(modal);
            } else {
                modal.innerHTML = html + '<br><button onclick="document.getElementById(\'cartModal\').remove()" class="btn btn-danger btn-sm">Close</button>';
            }
        });
}

// Remove the following event listener that adds the cart button
/* Remove this section
window.addEventListener('DOMContentLoaded', function() {
    let header = document.querySelector('.header-section .container .row');
    if (header) {
        let cartBtn = document.createElement('button');
        cartBtn.innerHTML = '<i class="fa fa-shopping-cart"></i> Cart';
        cartBtn.className = 'btn btn-warning btn-sm';
        cartBtn.style.marginLeft = '20px';
        cartBtn.onclick = showCartModal;
        header.appendChild(cartBtn);
    }
});
*/
</script>

<style>
.heart-animate { animation: heartBeat 0.4s; }
@keyframes heartBeat {
    0% { transform: scale(1); }
    30% { transform: scale(1.3); }
    60% { transform: scale(0.9); }
    100% { transform: scale(1); }
}
</style>

<?php
include('footer.php');
?>

</body>

</html>