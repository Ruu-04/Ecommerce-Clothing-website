<?php
// Initialize database connections
global $conn;
if (!isset($conn) || !$conn) {
    $conn = mysqli_connect('localhost', 'root', '', 'clothgpt');
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}
$db = $conn; // For legacy compatibility

function getRealIpUser()
{
    switch (true) {
        case (!empty($_SERVER['HTTP_X_REAL_IP'])):
            return $_SERVER['HTTP_X_REAL_IP'];
        case (!empty($_SERVER['HTTP_CLIENT_IP'])):
            return $_SERVER['HTTP_CLIENT_IP'];
        case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])):
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        default:
            return $_SERVER['REMOTE_ADDR'];
    }
}

function addCart()
{
    global $conn;

    if (isset($_GET['add_cart'])) {
        if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
            echo "<script>alert('Please log in first.')</script>";
            echo "<script>window.open('login.php','_self')</script>";
            return;
        }
        
        $ip_add = getRealIpUser();
        $user_email = $_SESSION['customer_email'];
        $p_id = $_GET['add_cart'];
        $qty = isset($_POST['product_qty']) ? $_POST['product_qty'] : 1;
        $size = isset($_POST['size']) ? $_POST['size'] : 'M';
        
        // Get user_id from users table using email
        $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
        $run_user = mysqli_query($conn, $get_user);
        
        if ($run_user && mysqli_num_rows($run_user) > 0) {
            $user_row = mysqli_fetch_assoc($run_user);
            $user_id = $user_row['id'];
            
            $check_product = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$p_id'";
            $run_check = mysqli_query($conn, $check_product);

            if ($run_check && mysqli_num_rows($run_check) > 0) {
                echo "<script>alert('Product already added.')</script>";
                echo "<script>window.open('product.php?product_id=$p_id','_self')</script>";
            } else {
                $query = "INSERT INTO cart (product_id, ip_add, qty, size, date, user_id) VALUES('$p_id','$ip_add','$qty','$size',NOW(),'$user_id')";
                $run_query = mysqli_query($conn, $query);

                if ($run_query) {
                    echo "<script>alert('Product added to Cart. Keep Shopping.')</script>";
                    echo "<script>window.open('product.php?product_id=$p_id','_self')</script>";
                } else {
                    echo "<script>alert('Error adding product to cart.')</script>";
                }
            }
        } else {
            echo "<script>alert('User not found.')</script>";
            echo "<script>window.open('login.php','_self')</script>";
        }
    }
}

// Retrieve Women Products for index slider
function getWProduct()
{
    global $conn;

    // Get products from main women's categories only (exclude Nine Hues)
    $categories = ['Traditional', 'Party', 'Casual', 'Formal', 'Kurtas', 'Blouses', 'Sarees', 'Lehengas', 'Tops', 'Co-ord Sets', 
                   'Durga Puja', 'Karwa Chauth', 'Dussehra', 'Diwali', 'Chhath Puja'];
    
    $category_list = "'" . implode("','", $categories) . "'";
    $get_products = "SELECT * FROM products WHERE category IN ($category_list) ORDER BY RAND() LIMIT 7";
    $run_products = mysqli_query($conn, $get_products);

    if ($run_products && mysqli_num_rows($run_products) > 0) {
        while ($row_products = mysqli_fetch_array($run_products)) {
            $products_id = $row_products['id'];
            $product_title = $row_products['title'];
            $product_price = $row_products['price'];
            $product_img1 = $row_products['image'];

            echo "
            <div class='product-item'>
                <div class='pi-pic' style='max-height:300px'>
                    <img src='$product_img1' alt='$product_title'>
                    <ul>
                        <li class='quick-view'><a href='product.php?product_id=$products_id' style='background:#fe4231;color:white'>View Details</a></li>
                    </ul>
                </div>
                <div class='pi-text'>
                    <a href='product.php?product_id=$products_id'>
                        <h5>$product_title</h5>
                    </a>
                    <div class='product-price'>
                       PKR $product_price
                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<div class='product-item'><p>No products available</p></div>";
    }
}

// Retrieve men Products for index slider

// Retrieve Products Catergories

function getProdCat()
{

    global $db;

    $get_p_cats = "select * from product_categories";
    $run_p_cats = mysqli_query($db, $get_p_cats);



    while ($row_p_cats = mysqli_fetch_array($run_p_cats)) {

        $p_cat_id = $row_p_cats['p_cat_id'];
        $p_cat_title = $row_p_cats['p_cat_title'];


        echo "


        <li><a href='shop.php?p_cat_id=$p_cat_id'>$p_cat_title</a></li>

        ";
    }
}

// Get all categories for admin dropdown
function getAllCategories()
{
    global $conn;
    
    // Ensure we have a connection
    if (!$conn) {
        $conn = mysqli_connect('localhost', 'root', '', 'clothgpt');
    }
    
    // Exclude Nine Hues categories from main category system
    $nineHuesCategories = ['White Wonder', 'Raring Red', 'Cool Blue', 'Vibrant Orange', 'Lush Green', 'Glistening Grey', 'Radiant Pink', 'Sunny Yellow', 'Pure Purple', 'Royal Purple'];
    
    $categories = [];
    $query = "SELECT DISTINCT category FROM products ORDER BY category";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $category = $row['category'];
            // Only include if not a Nine Hues category
            if (!in_array($category, $nineHuesCategories)) {
                $categories[] = $category;
            }
        }
    } else {
        // Updated fallback to main women's categories only
        $categories = ['Traditional', 'Party', 'Casual', 'Formal', 'Kurtas', 'Blouses', 'Sarees', 'Lehengas', 'Tops', 'Co-ord Sets', 
                       'Durga Puja', 'Karwa Chauth', 'Dussehra', 'Diwali', 'Chhath Puja'];
    }
    
    return $categories;
}

// Get main categories for shop sidebar
function getMainCategories()
{
    global $conn;
    
    if (!$conn) {
        $conn = mysqli_connect('localhost', 'root', '', 'clothgpt');
    }
    
    $query = "SELECT * FROM main_categories WHERE status = 'active' ORDER BY sort_order, name";
    $result = mysqli_query($conn, $query);
    
    $categories = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Get subcategories for a main category
function getSubcategories($main_category_id)
{
    global $conn;
    
    if (!$conn) {
        $conn = mysqli_connect('localhost', 'root', '', 'clothgpt');
    }
    
    $query = "SELECT * FROM subcategories WHERE main_category_id = ? AND status = 'active' ORDER BY sort_order, name";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $main_category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subcategories = [];
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
    
    return $subcategories;
}

// Retrieve Categories dynamically - show only main categories initially
function getCat()
{
    global $conn;
    
    // Ensure we have a connection
    if (!$conn) {
        $conn = mysqli_connect('localhost', 'root', '', 'clothgpt');
        if (!$conn) {
            // Fallback categories if connection fails
            $categories = ['Traditional', 'Party', 'Casual', 'Formal', 'Kurtas'];
            foreach ($categories as $cat) {
                $cat_url = 'shop.php?category=' . urlencode($cat);
                echo "<li class='hovclass'><a href='$cat_url'>$cat</a></li>";
            }
            return;
        }
    }
    
    // Check if we're viewing a specific main category to show subcategories
    $current_main_category = isset($_GET['main_category']) ? intval($_GET['main_category']) : null;
    
    // Add "All Categories" option
    echo "<li class='hovclass'><a href='shop.php' style='font-weight:bold;color:#fe4231;'>All Categories</a></li>";
    
    if ($current_main_category) {
        // Show subcategories for the selected main category
        $main_cat_query = mysqli_query($conn, "SELECT name FROM main_categories WHERE id=$current_main_category");
        if ($main_cat_query && mysqli_num_rows($main_cat_query) > 0) {
            $main_cat_row = mysqli_fetch_assoc($main_cat_query);
            $main_cat_name = $main_cat_row['name'];
            
            // Show back to main categories link
            echo "<li class='hovclass' style='border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:10px;'>";
            echo "<a href='shop.php' style='color:#666;font-size:0.9em;'><i class='fa fa-arrow-left'></i> Back to All Categories</a>";
            echo "</li>";
            
            // Show current main category
            echo "<li class='hovclass' style='margin-bottom:15px;'>";
            echo "<strong style='color:#333;font-size:1.1em;'>".htmlspecialchars($main_cat_name)."</strong>";
            echo "</li>";
            
            // Show subcategories
            $subcategories = getSubcategories($current_main_category);
            if (!empty($subcategories)) {
                foreach ($subcategories as $subcat) {
                    $subcat_url = 'shop.php?subcategory=' . $subcat['id'];
                    echo "<li class='hovclass'><a href='$subcat_url' style='padding-left:10px;color:#666;'>" . htmlspecialchars($subcat['name']) . "</a></li>";
                }
            } else {
                echo "<li class='hovclass'><span style='color:#999;font-style:italic;padding-left:10px;'>No subcategories available</span></li>";
            }
        }
    } else {
        // Show only main categories
        $main_categories = getMainCategories();
        
        if (!empty($main_categories)) {
            foreach ($main_categories as $main_cat) {
                $main_cat_url = 'shop.php?main_category=' . $main_cat['id'];
                echo "<li class='hovclass'>";
                echo "<a href='$main_cat_url' style='font-weight:500;color:#333;'>" . htmlspecialchars($main_cat['name']) . "</a>";
                echo "</li>";
            }
        }
        
        // Show legacy categories section
        $nineHuesCategories = ['White Wonder', 'Raring Red', 'Cool Blue', 'Vibrant Orange', 'Lush Green', 'Glistening Grey', 'Radiant Pink', 'Sunny Yellow', 'Pure Purple', 'Royal Purple'];
        
        $query = "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category LIMIT 8";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<li class='hovclass' style='margin-top:20px;border-top:1px solid #eee;padding-top:10px;'><strong style='color:#888;font-size:0.9em;'>Other Categories:</strong></li>";
            while ($row = mysqli_fetch_assoc($result)) {
                $cat = htmlspecialchars($row['category']);
                if (!in_array($cat, $nineHuesCategories)) {
                    $cat_url = 'shop.php?category=' . urlencode($cat);
                    echo "<li class='hovclass'><a href='$cat_url' style='color:#888;font-size:0.85em;'>$cat</a></li>";
                }
            }
        }
    }
}

function getPcatProd()
{
    global $db;

    if (isset($_GET['p_cat_id'])) {

        $p_cat_id = $_GET['p_cat_id'];

        $get_p_cat = "select * from product_categories where p_cat_id='$p_cat_id'";
        $run_p_cat = mysqli_query($db, $get_p_cat);

        $row_p_cat = mysqli_fetch_array($run_p_cat);

        $p_cat_title = $row_p_cat['p_cat_title'];
        $p_cat_desc = $row_p_cat['p_cat_desc'];

        $get_products = "select * from products where p_cat_id='$p_cat_id'";
        $run_products = mysqli_query($db, $get_products);

        $count = mysqli_num_rows($run_products);
        
        if ($count == 0) {

            echo "
                <div class='card' style='font-weight:bold; color:#fe4231'>
                    <div class='card-body'>No Products Available</div>
                </div>

                    ";
        } else {



            while ($row_products = mysqli_fetch_array($run_products)) {

                $products_id = $row_products['products_id'];
                $product_title = $row_products['product_title'];
                $product_price = $row_products['product_price'];
                $product_img1 = $row_products['product_img1'];

                echo "
        
                <div class='col-lg-4 col-sm-6'>
                <div class='product-item'>
                    <div class='pi-pic' style='max-height:350px'>
                        <img src='img/products/$product_img1' alt='$product_title'>
                        <ul>
                            <li class='quick-view'><a href='product.php?product_id=$products_id' style='background:#fe4231;color:white'>View Details</a></li>
                        </ul>
                    </div>
                    <div class='pi-text'>
                        <div class='catagory-name'></div>
                        <a href='product.php?product_id=$products_id'>
                            <h5>$product_title</h5>
                        </a>
                        <div class='product-price'>
                        PKR $product_price                    
                        </div>
                    </div>
                </div>
            </div>

    ";
            }
        }
    }
}


function getcatProd()
{
    global $db;

    if (isset($_GET['cat_id'])) {

        $cat_id = $_GET['cat_id'];

        $get_cat = "select * from category where cat_id='$cat_id'";
        $run_cat = mysqli_query($db, $get_cat);

        $row_cat = mysqli_fetch_array($run_cat);

        $p_cat_title = $row_cat['cat_title'];
        $p_cat_desc = $row_cat['cat_desc'];

        $get_products = "select * from products where cat_id='$cat_id'";
        $run_products = mysqli_query($db, $get_products);

        $count = mysqli_num_rows($run_products);





        if ($count == 0) {

            echo "
                <div class='card' style='font-weight:bold; color:#fe4231'>
                    <div class='card-body'>No Products Available</div>
                </div>

                    ";
        } else {



            while ($row_products = mysqli_fetch_array($run_products)) {

                $products_id = $row_products['products_id'];
                $product_title = $row_products['product_title'];
                $product_price = $row_products['product_price'];
                $product_img1 = $row_products['product_img1'];

                echo "
        
                <div class='col-lg-4 col-sm-6'>
                <div class='product-item'>
                    <div class='pi-pic' style='max-height:350px'>
                        <img src='img/products/$product_img1' alt='$product_title'>
                        <ul>
                            <li class='quick-view'><a href='product.php?product_id=$products_id' style='background:#fe4231;color:white'>View Details</a></li>
                        </ul>
                    </div>
                    <div class='pi-text'>
                        <div class='catagory-name'></div>
                        <a href='product.php?product_id=$products_id'>
                            <h5>$product_title</h5>
                        </a>
                        <div class='product-price'>
                        PKR $product_price                    
                        </div>
                    </div>
                </div>
            </div>

    ";
            }
        }
    }
}

function getProd()
{
    global $db;

    if (isset($_GET['product_id'])) {

        $product_id = $_GET['product_id'];

        $get_product_id = "select * from products where products_id='$product_id'";
        $run_product_id = mysqli_query($db, $get_product_id);

        $row_products = mysqli_fetch_array($run_product_id);

        $product_title = $row_products['product_title'];
        $product_price = $row_products['product_price'];
        $product_desc = $row_products['product_desc'];
        $product_img1 = $row_products['product_img1'];
        $product_img2 = $row_products['product_img2'];


        $get_p_cat_name = "select p_cat_title from products as P,product_categories as C where P.p_cat_id=C.p_cat_id and products_id=$product_id";
        $run_get_p_cat_name = mysqli_query($db, $get_p_cat_name);


        $row_p_cat_name = mysqli_fetch_array($run_get_p_cat_name);


        $p_cat_name = $row_p_cat_name['p_cat_title'];


        echo "
        
    <div class='col-lg-6' style='margin:0 auto'>
        <div class='product-pic-zoom  col-md-8' style='max-height:400px;margin: 0 0 30px 0'>
            <img class='product-big-img' src='img/products/$product_img1' alt='$product_title'>
            <div class='zoom-icon'>
                <i class='fa fa-search-plus'></i>
            </div>
        </div>
        <div class='product-thumbs'>
            <div class='product-thumbs-track ps-slider owl-carousel'>
                <div class='pt active' data-imgbigurl='img/products/$product_img1'><img src='img/products/$product_img1' alt='$product_title'></div>
                <div class='pt' data-imgbigurl='img/products/$product_img2'><img src='img/products/$product_img2' alt='$product_title'></div>
              </div>
        </div>
    </div>
    <div class='col-lg-6'>
        <div class='product-details'>
            <div class='pd-title'>
                <h3>$product_title</h3>
            </div>
           
            <div class='pd-desc'>
                <p>$product_desc</p>
                <h4>PKR $product_price</h4>
            </div>

            <ul class='pd-tags'>
                <li><span>CATEGORY</span>: $p_cat_name</li>
            </ul>
        
        ";
    }
}


function relatedProducts()
{
    global $conn;

    if (isset($_GET['product_id'])) {
        $product_id = intval($_GET['product_id']);
        
        // Get current product category
        $get_category = "SELECT category FROM products WHERE id = '$product_id'";
        $run_category = mysqli_query($conn, $get_category);
        
        if ($run_category && mysqli_num_rows($run_category) > 0) {
            $row_category = mysqli_fetch_assoc($run_category);
            $category = $row_category['category'];
            
            // Get related products from same category, excluding current product
            $get_r_products = "SELECT * FROM products WHERE category = '" . mysqli_real_escape_string($conn, $category) . "' AND id != '$product_id' LIMIT 4";
            $run_r_products = mysqli_query($conn, $get_r_products);

            if ($run_r_products && mysqli_num_rows($run_r_products) > 0) {
                while ($row_r_products = mysqli_fetch_array($run_r_products)) {
                    $p_id = $row_r_products['id'];
                    $p_name = $row_r_products['title'];
                    $p_img1 = $row_r_products['image'];
                    $p_price = $row_r_products['price'];

                    echo "<div class='col-lg-3 col-sm-6'>
                        <div class='product-item'>
                            <div class='pi-pic' style='max-height:250px'>
                                <img src='$p_img1' alt='$p_name'>
                                <ul>
                                    <li class='quick-view'><a href='product.php?product_id=$p_id' style='background:#fe4231;color:white'>View Details</a></li>
                                </ul>
                            </div>
                            <div class='pi-text'>
                                <a href='product.php?product_id=$p_id'>
                                    <h5>$p_name</h5>
                                </a>
                                <div class='product-price'>
                                    PKR $p_price
                                </div>
                            </div>
                        </div>
                    </div>";
                }
            } else {
                // If no related products, show random products
                $get_random = "SELECT * FROM products WHERE id != '$product_id' ORDER BY RAND() LIMIT 4";
                $run_random = mysqli_query($conn, $get_random);
                
                if ($run_random && mysqli_num_rows($run_random) > 0) {
                    while ($row_random = mysqli_fetch_array($run_random)) {
                        $p_id = $row_random['id'];
                        $p_name = $row_random['title'];
                        $p_img1 = $row_random['image'];
                        $p_price = $row_random['price'];

                        echo "<div class='col-lg-3 col-sm-6'>
                            <div class='product-item'>
                                <div class='pi-pic' style='max-height:250px'>
                                    <img src='$p_img1' alt='$p_name'>
                                    <ul>
                                        <li class='quick-view'><a href='product.php?product_id=$p_id' style='background:#fe4231;color:white'>View Details</a></li>
                                    </ul>
                                </div>
                                <div class='pi-text'>
                                    <a href='product.php?product_id=$p_id'>
                                        <h5>$p_name</h5>
                                    </a>
                                    <div class='product-price'>
                                        PKR $p_price
                                    </div>
                                </div>
                            </div>
                        </div>";
                    }
                } else {
                    echo "<div class='col-12'><p>No related products available.</p></div>";
                }
            }
        } else {
            echo "<div class='col-12'><p>No related products available.</p></div>";
        }
    }
}


function items()
{
    global $conn;

    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "0";
        return;
    }

    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $run_items = mysqli_query($conn, $get_items);
        
        if ($run_items) {
            $count_items = mysqli_num_rows($run_items);
            echo $count_items;
        } else {
            echo "0";
        }
    } else {
        echo "0";
    }
}


function total_price()
{
    global $conn;

    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "PKR 0";
        return;
    }

    $user_email = $_SESSION['customer_email'];
    $total = 0;
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $run_items = mysqli_query($conn, $get_items);
        
        if ($run_items) {
            while ($row_items = mysqli_fetch_array($run_items)) {
                $p_id = $row_items['product_id'];
                $pro_qty = $row_items['qty'];

                $get_price = "SELECT * FROM products WHERE id = '$p_id'";
                $run_price = mysqli_query($conn, $get_price);

                if ($run_price) {
                    while ($row_price = mysqli_fetch_array($run_price)) {
                        $sub_price = $row_price['price'] * $pro_qty;
                        $total += $sub_price;
                    }
                }
            }
        }
    }
    echo "PKR " . $total;
}

$countrows = 0;

function cart_items()
{
    global $conn;

    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "<div class='card col-md-3 col-10' style='margin:0 auto; border-radius:25px 5px;box-shadow: inset -12px -8px 40px #e5e5e5;'>
            <div class='card-body'>
               <h5 style='text-align:center;font-weight:500'> No items in Cart </h5>
            </div>
        </div>";
        return;
    }

    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id' ORDER BY date DESC";
        $run_items = mysqli_query($conn, $get_items);
        
        if (!$run_items || mysqli_num_rows($run_items) == 0) {
            echo "<div class='card col-md-3 col-10' style='margin:0 auto; border-radius:25px 5px;box-shadow: inset -12px -8px 40px #e5e5e5;'>
                <div class='card-body'>
                   <h5 style='text-align:center;font-weight:500'> No items in Cart </h5>
                </div>
            </div>";
        } else {
            echo "<thead style='font-size: larger;'>
                <tr>
                    <th>Image</th>
                    <th class='p-name'>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>";

            while ($row_items = mysqli_fetch_array($run_items)) {
                $p_id = $row_items['product_id'];
                $pro_qty = $row_items['qty'];

                $get_item = "SELECT * FROM products WHERE id = '$p_id'";
                $run_item = mysqli_query($conn, $get_item);

                if ($run_item) {
                    while ($row_item = mysqli_fetch_array($run_item)) {
                        $pro_id = $row_item['id'];
                        $pro_name = $row_item['title'];
                        $pro_price = $row_item['price'];
                        $pro_img1 = $row_item['image'];
                        $pro_total_p = $pro_price * $pro_qty;
                        
                        echo "<tr style='border-bottom: 0.5px solid #ebebeb'>
                           <td class='cart-pic first-row'><img src='$pro_img1' alt='$pro_name' style='max-height:100px'></td>
                           <td class='cart-title first-row'>
                               <h5><a href='product.php?product_id=$pro_id' style='color:black;font-weight:bold'>$pro_name</h5>
                           </td>
                           <td class='p-price first-row'>PKR $pro_price</td>
                           <td class='qua-col first-row'>
                               <div class='quantity'>
                                   <div class='pro-qty'>
                                       <input id = 'qqty' type='text' value='$pro_qty'>
                                   </div>
                               </div>
                           </td>
                           <td class='total-price first-row'>PKR $pro_total_p</td>
                           <td class='close-td first-row'><a href='shopping-cart.php?del=$pro_id'><i class='ti-close' style='color:black'></i></a></td>
                       </tr>";
                    }
                }
            }
        }
    } else {
        echo "<div class='card col-md-3 col-10' style='margin:0 auto; border-radius:25px 5px;box-shadow: inset -12px -8px 40px #e5e5e5;'>
            <div class='card-body'>
               <h5 style='text-align:center;font-weight:500'> No items in Cart </h5>
            </div>
        </div>";
    }
}

function cart_icon_prod()
{
    global $conn;

    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "<p style='text-align:center; font-weight:500;color:#fe4231'>Cart Empty </p>";
        return;
    }

    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id' ORDER BY date DESC LIMIT 0,2";
        $run_items = mysqli_query($conn, $get_items);

        if (!$run_items || mysqli_num_rows($run_items) == 0) {
            echo "<p style='text-align:center; font-weight:500;color:#fe4231'>Cart Empty </p>";
        } else {
            while ($row_items = mysqli_fetch_array($run_items)) {
                $p_id = $row_items['product_id'];
                $pro_qty = $row_items['qty'];

                $get_item = "SELECT * FROM products WHERE id = '$p_id'";
                $run_item = mysqli_query($conn, $get_item);

                if ($run_item) {
                    while ($row_item = mysqli_fetch_array($run_item)) {
                        $pro_name = $row_item['title'];
                        $pro_price = $row_item['price'];
                        $pro_img1 = $row_item['image'];
                        $pro_total_p = $pro_price * $pro_qty;
                        
                        echo "<tr>
                            <td class='si-pic'><img src='$pro_img1' alt='$pro_name' style='max-height:70px'></td>
                            <td class='si-text'>
                                <div class='product-selected'>
                                    <p>PKR $pro_price x $pro_qty</p>
                                    <h6>$pro_name</h6>
                                </div>
                            </td>
                            <td class='si-close'>
                                <a href='shopping-cart.php?delcart=$p_id'> <i class='ti-close' style='color:black'></i></a>
                            </td>
                        </tr>";
                    }
                }
            }
        }
    } else {
        echo "<p style='text-align:center; font-weight:500;color:#fe4231'>Cart Empty </p>";
    }
}

// Function for checkout products display
function checkoutProds()
{
    global $conn;

    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "<li>No items in cart <span>PKR 0</span></li>";
        return;
    }

    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id' ORDER BY date DESC";
        $run_items = mysqli_query($conn, $get_items);
        
        if ($run_items && mysqli_num_rows($run_items) > 0) {
            while ($row_items = mysqli_fetch_array($run_items)) {
                $p_id = $row_items['product_id'];
                $pro_qty = $row_items['qty'];

                $get_item = "SELECT * FROM products WHERE id = '$p_id'";
                $run_item = mysqli_query($conn, $get_item);

                if ($run_item) {
                    while ($row_item = mysqli_fetch_array($run_item)) {
                        $pro_name = $row_item['title'];
                        $pro_price = $row_item['price'];
                        $pro_total_p = $pro_price * $pro_qty;
                        
                        echo "<li>$pro_name x $pro_qty <span>PKR $pro_total_p</span></li>";
                    }
                }
            }
        } else {
            echo "<li>No items in cart <span>PKR 0</span></li>";
        }
    } else {
        echo "<li>No items in cart <span>PKR 0</span></li>";
    }
}



