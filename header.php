<?php
if (!headers_sent()) {
    ob_start(); // Start output buffering if headers not sent
}
require_once('config.php');
include('db.php');
include_once('functions.php');
?>


<!DOCTYPE html>
<html lang="en">

<meta charset="UTF-8">
<meta name="description" content="ClothGPT - Women's Clothing E-commerce">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClothGPT - Women's Clothing</title>

<!-- Google Fonts Used -->
<link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
<link href='https://fonts.googleapis.com/css?family=Sofia' rel='stylesheet'>

<!-- Tab Icon -->

<link rel="icon" href="img/icon.svg">

<!-- Css Styles -->
<link rel='stylesheet' href='css/bootstrap.min.css' type='text/css'>
<link rel='stylesheet' href='css/font-awesome.min.css' type='text/css'>
<link rel='stylesheet' href='css/themify-icons.css' type='text/css'>
<link rel='stylesheet' href='css/elegant-icons.css' type='text/css'>
<link rel='stylesheet' href='css/owl.carousel.min.css' type='text/css'>
<link rel='stylesheet' href='css/slicknav.min.css' type='text/css'>
<link rel='stylesheet' href='css/style.css?v=<?php echo time(); ?>' type='text/css'>
<link rel='stylesheet' href='css/checkout-fix.css?v=<?php echo time(); ?>' type='text/css'>
<link rel='stylesheet' href='css/nine-hues-enhancement.css?v=<?php echo time(); ?>' type='text/css'>


</head>

<body>

<script>
// Function to update wishlist count dynamically
function updateWishlistCountInHeader() {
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

// Function to toggle user dropdown
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const userIcon = document.querySelector('.user-icon');
    const dropdown = document.getElementById('userDropdown');
    if (userIcon && dropdown && !userIcon.contains(event.target)) {
        dropdown.style.display = 'none';
    }
});

// Update wishlist count on page load
window.addEventListener('DOMContentLoaded', function() {
    // Only update if user is logged in
    <?php if(isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset'): ?>
    setTimeout(updateWishlistCountInHeader, 500); // Small delay to ensure page is ready
    <?php endif; ?>
});
</script>

    <!-- Page Pre Load Section-->

    <div id="preload">
        <div class="load">
        </div>
    </div>

    <!-- Header Section-->
    <header class="header-section">
        <!-- Top Bar -->
        <div class="header-top" id="top">
            <div class="container-fluid px-3">
                <div class="row align-items-center">
                    <!-- Left Side: Social Icons -->
                    <div class="col-6">
                        <div class="top-social d-flex align-items-center">
                            <a href="https://www.facebook.com/" target="_blank"><i class="ti-facebook"></i></a>
                            <a href="https://twitter.com/explore" target="_blank"><i class="ti-twitter-alt"></i></a>
                            <a href="https://www.instagram.com/?hl=en" target="_blank"><i class="ti-instagram"></i></a>
                        </div>
                    </div>
                    
                    <!-- Right Side: User Actions -->
                    <div class="col-6">
                        <div class="d-flex justify-content-end align-items-center">
                            <ul class="nav-right d-flex align-items-center mb-0" style="gap:35px;list-style:none;">
                                <li>
                                    <a href="admin_login.php" style="font-weight:bold;color:#fe4231;text-decoration:none;font-size:14px;padding:8px 12px;border-radius:20px;background:linear-gradient(135deg, #fff5f5, #ffe8e8);transition:all 0.3s ease;">Admin Login</a>
                                </li>
                                <li class="wishlist-icon" style="position:relative;">
                                    <a href="<?php echo isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset' ? 'wishlist.php' : 'login.php'; ?>" style="color:#333;text-decoration:none;display:flex;align-items:center;padding:8px;border-radius:50%;background:#f8f9fa;transition:all 0.3s ease;">
                                        <i class="fa fa-heart" style="font-size:18px;"></i>
                                        <span id="wishlist-count" style="position:absolute;top:-5px;right:-5px;background:#fe4231;color:#fff;border-radius:50%;padding:2px 6px;font-size:10px;min-width:18px;text-align:center;box-shadow:0 2px 4px rgba(254,66,49,0.3);">
                                            <?php
                                            if(isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') {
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
                                                        echo $count;
                                                    } else {
                                                        echo "0";
                                                    }
                                                } else {
                                                    echo "0";
                                                }
                                            } else {
                                                echo "0";
                                            }
                                            ?>
                                        </span>
                                    </a>
                                </li>
                                <li class="user-icon dropdown" style="position:relative;">
                                    <div class="login-panel" style="cursor:pointer;display:flex;align-items:center;padding:8px;border-radius:50%;background:#f8f9fa;transition:all 0.3s ease;" onclick="toggleUserDropdown()">
                                        <i class="fa fa-user" style="font-size:18px;color:#333;"></i>
                                    </div>
                                    <div class="user-dropdown" id="userDropdown" style="position:absolute;top:100%;right:0;background:white;border:1px solid #ddd;border-radius:5px;box-shadow:0 4px 8px rgba(0,0,0,0.1);min-width:180px;z-index:1000;display:none;">
                                        <?php if ($_SESSION['customer_email'] == 'unset') { ?>
                                        <a href="login.php" style="display:block;padding:12px 16px;text-decoration:none;color:#333;border-bottom:1px solid #eee;">
                                            <i class="fa fa-sign-in" style="margin-right:8px;"></i> Login
                                        </a>
                                        <a href="register.php" style="display:block;padding:12px 16px;text-decoration:none;color:#333;">
                                            <i class="fa fa-user-plus" style="margin-right:8px;"></i> Sign Up
                                        </a>
                                        <?php } else { ?>
                                        <a href="account.php?orders" style="display:block;padding:12px 16px;text-decoration:none;color:#333;border-bottom:1px solid #eee;">
                                            <i class="fa fa-user" style="margin-right:8px;"></i> My Account
                                        </a>
                                        <a href="logout.php" style="display:block;padding:12px 16px;text-decoration:none;color:#fe4231;">
                                            <i class="fa fa-sign-out" style="margin-right:8px;"></i> Log Out
                                        </a>
                                        <?php } ?>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Bar -->
        <div class="container-fluid px-0" style="display: block !important; visibility: visible !important;">
            <div class="inner-header" style="display: flex !important; visibility: visible !important; background: white !important; min-height: 80px !important; padding: 0 !important; border-bottom: 1px solid #e9ecef !important; align-items: center !important;">
                <div class="row align-items-center no-gutters w-100" style="display: flex !important; visibility: visible !important; margin: 0 !important;">
                    <div class="col-lg-3 col-md-3" style="display: flex !important; visibility: visible !important; align-items: center !important;">
                        <div class="logo" style="display: flex !important; visibility: visible !important; padding: 0 30px !important; align-items: center !important;">
                            <a href="index.php" style="text-decoration:none; display: block !important; visibility: visible !important;">
                                <span style="font-family: 'Sofia', cursive !important; font-size: 2rem !important; color: #fe4231 !important; font-weight: bold !important; display: block !important; visibility: visible !important;">ClothGPT</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6" style="display: flex !important; visibility: visible !important; justify-content: center !important; align-items: center !important;">
                        <div class="search-container" style="display: block !important; visibility: visible !important; width: 100% !important; max-width: 600px !important; padding: 0 20px !important;">
                            <form method="post" style="display: block !important; visibility: visible !important;">
                                <div class="input-group" style="position: relative !important; display: block !important; visibility: visible !important; background: white !important; border: 2px solid #e9ecef !important; border-radius: 30px !important; overflow: hidden !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1) !important;">
                                    <input type="text" name="search" placeholder="Search for products, brands, categories..." required style="border: none !important; border-radius: 30px !important; padding: 15px 60px 15px 25px !important; font-size: 15px !important; width: 100% !important; height: 55px !important; display: block !important; visibility: visible !important; outline: none !important; background: white !important;">
                                    <button type="submit" name="submit" style="position: absolute !important; right: 5px !important; top: 50% !important; transform: translateY(-50%) !important; background: linear-gradient(135deg, #fe4231 0%, #ff5722 100%) !important; border: none !important; border-radius: 25px !important; padding: 12px 18px !important; color: white !important; font-size: 16px !important; cursor: pointer !important; display: flex !important; visibility: visible !important; align-items: center !important; justify-content: center !important; width: 45px !important; height: 45px !important;"><i class="ti-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3" style="display: flex !important; visibility: visible !important; justify-content: flex-end !important; align-items: center !important;">
                        <div class="cart-section" style="display: flex !important; visibility: visible !important; padding: 0 30px !important; align-items: center !important;">
                            <?php if (isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') { ?>
                            <ul class="nav-right d-flex align-items-center justify-content-end" style="list-style:none; margin:0; display: flex !important; visibility: visible !important; gap: 15px !important;">
                                <li class="cart-icon" style="display: block !important; visibility: visible !important;">
                                    <a href="shopping-cart.php" style="display: flex !important; visibility: visible !important; align-items: center !important; gap: 10px !important; padding: 12px 20px; border-radius: 25px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); color: #495057; text-decoration: none; transition: all 0.3s ease; border: 2px solid transparent;">
                                        <i class="icon_bag_alt" style="font-size: 20px;"></i>
                                        <span class="total-count" style="background: #fe4231; color: white; border-radius: 15px; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; box-shadow: 0 2px 4px rgba(254, 66, 49, 0.3);"><?php items(); ?></span>
                                    </a>
                                    <div class="cart-hover">
                                        <div class="select-items">
                                            <table>
                                                <tbody>
                                                    <?php cart_icon_prod(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="select-total">
                                            <span>total:</span>
                                            <h5><?php total_price(); ?></h5>
                                        </div>
                                        <div class="select-button">
                                            <a href="shopping-cart.php" class="primary-btn view-card">VIEW ALL ITEMS</a>
                                            <a href="check-out.php" class="primary-btn checkout-btn">CHECK OUT</a>
                                        </div>
                                    </div>
                                </li>
                                <li class="cart-price" style="font-weight: 700 !important; color: #fe4231 !important; font-size: 18px !important; padding: 10px 20px; background: linear-gradient(135deg, #fff5f5, #ffe8e8); border-radius: 25px; border: 2px solid #fdd; display: block !important; visibility: visible !important; box-shadow: 0 2px 8px rgba(254, 66, 49, 0.15); transition: all 0.3s ease;"><?php total_price(); ?></li>
                            </ul>
                            <?php } else { ?>
                            <div class="login-prompt" style="display: flex !important; visibility: visible !important; align-items: center !important; justify-content: center !important;">
                                <a href="login.php" style="background: linear-gradient(135deg, #fe4231 0%, #ff5722 100%); color: white; padding: 12px 25px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-flex !important; visibility: visible !important; align-items: center; box-shadow: 0 3px 10px rgba(254, 66, 49, 0.3); font-size: 15px;">
                                    <i class="fa fa-sign-in" style="margin-right: 10px; font-size: 16px;"></i>Login to Shop
                                </a>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Lower Bar -->
        <div class="nav-item">
            <div class="container-fluid px-0">
                <div class="row no-gutters">
                    <div class="col-lg-4 col-md-4">
                        <div class="nav-depart">
                            <div class="depart-btn" style="width: 100%; padding: 18px 25px; background: #fe4231; color: white; border-radius: 0; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; display: flex; align-items: center; justify-content: space-between; min-height: 64px;">
                                <div style="display: flex; align-items: center;">
                                    <i class="ti-menu" style="margin-right: 12px; font-size: 16px;"></i>
                                    <span>ALL CATEGORIES</span>
                                    <i class="ti-angle-down" style="margin-left: 12px; font-size: 14px;"></i>
                                </div>
                                <ul class="depart-hover" style="width: 350px; max-height: 500px; overflow-y: auto; border-radius: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border: none; z-index: 9999;">
                                    <?php
                                    // Show main categories with subcategories
                                    try {
                                        if (function_exists('getMainCategories')) {
                                            $main_categories = getMainCategories();
                                            if (!empty($main_categories)) {
                                                foreach ($main_categories as $main_cat) {
                                                    $main_cat_url = 'shop.php?main_category=' . $main_cat['id'];
                                                    echo "<li><a href='$main_cat_url' style='font-weight:600; padding: 15px 25px; display: block; font-size: 15px; border-bottom: 1px solid #f0f0f0;'>".htmlspecialchars($main_cat['name'])."</a>";
                                                    
                                                    // Show subcategories
                                                    $subcategories = getSubcategories($main_cat['id']);
                                                    if (!empty($subcategories)) {
                                                        echo "<ul style='margin: 0; background: #f8f9fa; border-left: 4px solid #fe4231;'>";
                                                        foreach ($subcategories as $subcat) {
                                                            $subcat_url = 'shop.php?subcategory=' . $subcat['id'];
                                                            echo "<li><a href='$subcat_url' style='font-size:14px; padding: 12px 30px; display: block; color: #555; border-bottom: 1px solid #eee;'>".htmlspecialchars($subcat['name'])."</a></li>";
                                                        }
                                                        echo "</ul>";
                                                    }
                                                    echo "</li>";
                                                }
                                            }
                                        }
                                        
                                        // Also show legacy categories
                                        echo "<li><hr style='margin:15px 0; border-color: #ddd;'></li>";
                                        echo "<li><strong style='color:#888; padding: 15px 25px; display: block; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;'>Legacy Categories:</strong></li>";
                                        
                                        if (function_exists('getAllCategories')) {
                                            $existing_categories = getAllCategories();
                                            if (!empty($existing_categories)) {
                                                foreach ($existing_categories as $cat) {
                                                    $cat_url = 'shop.php?category=' . urlencode($cat);
                                                    echo "<li><a href='$cat_url' style='font-size:14px;color:#666; padding: 12px 25px; display: block; border-bottom: 1px solid #f0f0f0;'>$cat</a></li>";
                                                }
                                            } else {
                                                echo "<li><a href='#' style='padding: 12px 25px; display: block; color: #999;'>No categories found</a></li>";
                                            }
                                        } else {
                                            echo "<li><a href='#' style='padding: 12px 25px; display: block; color: #999;'>Function not found</a></li>";
                                        }
                                    } catch (Exception $e) {
                                        echo "<li><a href='#' style='padding: 12px 25px; display: block; color: #999;'>Error: " . $e->getMessage() . "</a></li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8 col-md-8">
                        <nav class="nav-menu">
                            <ul class="d-flex justify-content-center align-items-center mb-0" style="list-style:none; gap:0; height: 64px; width: 100%; margin: 0; padding: 0;">
                                <li class="<?php if ($active == 'Home') echo "active" ?>" style="height: 100%; display: flex; align-items: center;">
                                    <a href="index.php" style="font-size: 16px; font-weight: 600; text-decoration: none; padding: 20px 40px; display: flex; align-items: center; height: 64px; color: white; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease;">HOME</a>
                                </li>
                                <li class="<?php if ($active == 'Shop') echo "active" ?>" style="height: 100%; display: flex; align-items: center;">
                                    <a href="shop.php" style="font-size: 16px; font-weight: 600; text-decoration: none; padding: 20px 40px; display: flex; align-items: center; height: 64px; color: white; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease;">SHOP</a>
                                </li>
                                <li class="<?php if ($active == 'Contact') echo "active" ?>" style="height: 100%; display: flex; align-items: center;">
                                    <a href="contact.php" style="font-size: 16px; font-weight: 600; text-decoration: none; padding: 20px 40px; display: flex; align-items: center; height: 64px; color: white; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease;">CONTACT</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div id="mobile-menu-wrap"></div>
            </div>
        </div>
    </header>
    <!-- Header End -->


    <?php
    if (isset($_GET['delcart'])) {


        $p_id = $_GET['delcart'];


        $query = "Delete from cart where products_id='$p_id'";

        $run_query = mysqli_query($con, $query);

        echo "<script>window.open('index.php','_self')</script>";
    }


    if (isset($_POST['submit'])) {

        $item = $_POST["search"];

        $get_product = "select * from products where product_title LIKE '%$item%' LIMIT 0,1";

        $run_product = mysqli_query($con, $get_product);

        $count = mysqli_num_rows($run_product);

        if ($count > 0) {

            $row_product = mysqli_fetch_array($run_product);

            $products_id = $row_product['products_id'];



            echo "<script>window.open('product.php?product_id=$products_id','_self')</script>";
        } else {

            echo "
            <script>
                    bootbox.alert({
                        message: 'No product found',
                        backdrop: true
                    });
            </script>";

        }
    }
    ?>