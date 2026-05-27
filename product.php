<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Product";
include("db.php");
include("functions.php");
include('header.php');

// Ensure session is started after output buffering
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}

// Fetch product details from new products table
$product = null;
if (isset($_GET['product_id'])) {
    $id = intval($_GET['product_id']);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    if ($res && mysqli_num_rows($res)) {
        $product = mysqli_fetch_assoc($res);
    }
}
// Check if in wishlist (for logged-in user)
$in_wishlist = false;
if ($product && isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $pid = $product['id'];
    $wres = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id=$uid AND product_id=$pid");
    $in_wishlist = mysqli_num_rows($wres) > 0;
}
?>
<div style="overflow: hidden;">
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="index.php"><i class="fa fa-home"></i> Home</a>
                        <a href="shop.php">Shop</a>
                        <span>Details</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Product Shop Section Begin -->
    <section class="product-shop spad page-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="filter-widget">
                        <h4 class="fw-title">Categories</h4>
                        <ul class="filter-catagories">
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <?php if ($product): ?>
                        <div class="col-lg-6">
                            <div class="product-pic-zoom col-md-8" style="max-height:500px;margin: 0 0 30px 0">
                                <!-- Main Product Image -->
                                <img id="main-product-image" class="product-big-img" 
                                     src="<?php echo $product['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>"
                                     style="width: 100%; height: 400px; object-fit: cover; transition: all 0.5s ease;">
                                <div class="zoom-icon">
                                    <i class="fa fa-search-plus"></i>
                                </div>
                            </div>
                            
                            <!-- Thumbnail Images for Selected Color -->
                            <div id="product-thumbnails" class="row" style="margin-top: 15px;">
                                <!-- thumbnails will be populated by JavaScript -->
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="product-details">
                                <div class="pd-title d-flex align-items-center">
                                    <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                    <button id="wishlist-btn" class="btn btn-link ms-3" style="font-size:2rem;color:<?php echo $in_wishlist?'#e74c3c':'#bbb'; ?>;" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                        <i class="fa fa-heart"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <div class="pd-desc">
                                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                                    <h4>₹<?php echo $product['price']; ?></h4>
                                </div>
                                <ul class="pd-tags">
                                    <li><span>CATEGORY</span>: <?php echo $product['category']; ?></li>
                                </ul>
                                <form action='' method='post'>
                                    <?php if (!empty($product['sizes'])): ?>
                                    <div class="form-group mb-2">
                                        <label><strong>Size:</strong></label><br>
                                        <?php $sizes = explode(',', $product['sizes']);
                                        foreach ($sizes as $sz): 
                                            $size_trim = trim($sz);
                                            if (!empty($size_trim)):
                                        ?>
                                            <label class='me-3' style="margin-right: 15px;">
                                                <input type='radio' name='size' value='<?php echo $size_trim; ?>' required> 
                                                <span class="size-option"><?php echo $size_trim; ?></span>
                                            </label>
                                        <?php endif; endforeach; ?>
                                    </div>
                                    <?php else: ?>
                                    <!-- For products without sizes (like sarees), add hidden input -->
                                    <input type='hidden' name='size' value='One Size'>
                                    <div class="form-group mb-2">
                                        <label><strong>Size:</strong></label><br>
                                        <span class="text-muted">One Size (No size selection needed)</span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="form-group mb-3">
                                        <label><strong>Colour:</strong></label><br>
                                        <?php $colours = explode(',', $product['colours']);
                                        foreach ($colours as $index => $col): 
                                            $color_trim = trim($col);
                                        ?>
                                            <label class='me-3' style="margin-right: 15px; cursor: pointer;">
                                                <input type='radio' name='colour' value='<?php echo $color_trim; ?>' 
                                                       <?php echo $index == 0 ? 'checked' : ''; ?>
                                                       onchange="changeProductImages('<?php echo $color_trim; ?>')" required> 
                                                <span class="color-option" style="display: inline-block; width: 20px; height: 20px; 
                                                      background-color: <?php echo strtolower($color_trim); ?>; 
                                                      border: 2px solid #ddd; margin-right: 5px; vertical-align: middle;
                                                      border-radius: 3px;"></span>
                                                <?php echo $color_trim; ?>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label>Quantity:</label>
                                        <input type='number' value='1' min='1' name="product_qty" class="form-control" style="width:100px;display:inline-block">
                                    </div>
                                    <button type="submit" name="add_cart" class="btn btn-primary">Add to Cart</button>
                                </form>
                                
                                <!-- Handle Add to Cart -->
                                <?php
                                if (isset($_POST['add_cart'])) {
                                    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
                                        echo "<script>alert('Please log in first.');</script>";
                                        echo "<script>window.open('login.php','_self');</script>";
                                    } else {
                                        $user_email = $_SESSION['customer_email'];
                                        $p_id = $product['id'];
                                        $qty = isset($_POST['product_qty']) ? intval($_POST['product_qty']) : 1;
                                        $size = isset($_POST['size']) ? $_POST['size'] : '';
                                        $colour = isset($_POST['colour']) ? $_POST['colour'] : '';
                                        
                                        // Get user_id from users table using email
                                        $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
                                        $run_user = mysqli_query($conn, $get_user);
                                        
                                        if ($run_user && mysqli_num_rows($run_user) > 0) {
                                            $user_row = mysqli_fetch_assoc($run_user);
                                            $user_id = $user_row['id'];
                                            
                                            // Check if product already in cart
                                            $check_product = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$p_id'";
                                            $run_check = mysqli_query($conn, $check_product);

                                            if ($run_check && mysqli_num_rows($run_check) > 0) {
                                                echo "<script>alert('Product already in cart.');</script>";
                                            } else {
                                                $ip_add = $_SERVER['REMOTE_ADDR'];
                                                $query = "INSERT INTO cart (product_id, ip_add, qty, size, colour, date, user_id) VALUES('$p_id','$ip_add','$qty','$size','$colour',NOW(),'$user_id')";
                                                $run_query = mysqli_query($conn, $query);

                                                if ($run_query) {
                                                    echo "<script>alert('Product added to Cart successfully!');</script>";
                                                    echo "<script>window.open('product.php?product_id=$p_id','_self');</script>";
                                                } else {
                                                    echo "<script>alert('Error adding product to cart.');</script>";
                                                }
                                            }
                                        } else {
                                            echo "<script>alert('User not found.');</script>";
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="col-12"><div class="alert alert-danger">Product not found.</div></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<div class="related-products spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>More like this</h2>
                </div>
            </div>
        </div>

        <div class="row">

            <?php

            relatedProducts();
            ?>

        </div>
    </div>
</div>
</div>

<?php
include('footer.php');
?>

<style>
.heart-animate { animation: heartBeat 0.4s; }
@keyframes heartBeat {
    0% { transform: scale(1); }
    30% { transform: scale(1.3); }
    60% { transform: scale(0.9); }
    100% { transform: scale(1); }
}
</style>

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

function toggleWishlist(pid) {
    fetch('wishlist_toggle.php?product_id=' + pid)
        .then(res => res.json())
        .then(data => {
            const btn = document.getElementById('wishlist-btn');
            if (data.status === 'added') {
                btn.style.color = '#e74c3c';
                btn.classList.add('heart-animate');
                updateWishlistCount(); // Update counter
            } else {
                btn.style.color = '#bbb';
                btn.classList.remove('heart-animate');
                updateWishlistCount(); // Update counter
            }
        });
}

// Enhanced functionality for color-based image switching
function changeProductImages(selectedColor) {
    const productId = <?php echo isset($product['id']) ? $product['id'] : 0; ?>;
    const mainImage = document.getElementById('main-product-image');
    const thumbnailsContainer = document.getElementById('product-thumbnails');
    
    // Clear existing thumbnails
    thumbnailsContainer.innerHTML = '';
    
    // Fetch color-specific images
    fetch(`get_product_images.php?product_id=${productId}&color=${encodeURIComponent(selectedColor)}`)
        .then(res => res.json())
        .then(data => {
            if (data.images && data.images.length > 0) {
                const images = data.images;
                
                // Set main image to the primary image of selected color
                const primaryImage = images.find(img => img.is_primary) || images[0];
                mainImage.src = primaryImage.path;
                
                // Create thumbnails for all images of this color
                images.forEach((image, index) => {
                    const thumbnailCol = document.createElement('div');
                    thumbnailCol.className = 'col-3';
                    
                    const thumbnailImg = document.createElement('img');
                    thumbnailImg.src = image.path;
                    thumbnailImg.className = 'thumbnail-image' + (index === 0 ? ' active' : '');
                    thumbnailImg.style.cssText = 'width: 80px; height: 80px; object-fit: cover; border: 2px solid #ddd; border-radius: 5px; cursor: pointer; transition: all 0.3s ease; margin: 5px;';
                    thumbnailImg.onclick = function() {
                        changeMainImage(image.path, this);
                    };
                    
                    // Add hover effects
                    thumbnailImg.onmouseover = function() {
                        this.style.borderColor = '#007bff';
                        this.style.transform = 'scale(1.05)';
                    };
                    thumbnailImg.onmouseout = function() {
                        if (!this.classList.contains('active')) {
                            this.style.borderColor = '#ddd';
                        }
                        this.style.transform = 'scale(1)';
                    };
                    
                    thumbnailCol.appendChild(thumbnailImg);
                    thumbnailsContainer.appendChild(thumbnailCol);
                });
            }
        })
        .catch(err => {
            console.error('Error fetching color images:', err);
            // Fallback to default image
            mainImage.src = '<?php echo $product['image']; ?>';
        });
}

function changeMainImage(imageSrc, thumbnailElement) {
    const mainImage = document.getElementById('main-product-image');
    mainImage.src = imageSrc;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-image').forEach(thumb => {
        thumb.classList.remove('active');
        thumb.style.borderColor = '#ddd';
        thumb.style.boxShadow = 'none';
    });
    thumbnailElement.classList.add('active');
    thumbnailElement.style.borderColor = '#007bff';
    thumbnailElement.style.boxShadow = '0 0 10px rgba(0,123,255,0.3)';
}

// Initialize with first color on page load
document.addEventListener('DOMContentLoaded', function() {
    const firstColorRadio = document.querySelector('input[name="colour"]:checked');
    if (firstColorRadio) {
        changeProductImages(firstColorRadio.value);
    }
});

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