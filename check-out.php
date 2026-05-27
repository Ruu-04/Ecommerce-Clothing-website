<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Checkout";
include('db.php');
include("functions.php");
include("header.php");
?>


<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <a href="shop.php">Shop</a>
                    <span>Check Out</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->


<!-- Shopping Cart Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <form class="checkout-form" method="post">
            <div class="row">
                <!-- Address Selection Section -->
                <div class="col-lg-6">
                    <div class="checkout-content">
                        <h4><i class="fa fa-map-marker"></i> Delivery Address</h4>
                        
                        <!-- Address Selection -->
                        <div id="address-selection" class="mb-4">
                            <div id="addresses-list">
                                <!-- Addresses will be loaded here -->
                            </div>
                            
                            <button type="button" class="btn btn-outline-primary" id="add-new-address-btn">
                                <i class="fa fa-plus"></i> Add New Address
                            </button>
                        </div>
                        
                        <!-- Add New Address Form (Hidden by default) -->
                        <div id="new-address-form" class="card" style="display: none;">
                            <div class="card-header">
                                <h5><i class="fa fa-plus"></i> Add New Address</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Full Name *</label>
                                        <input type="text" id="new-full-name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Phone Number *</label>
                                        <input type="tel" id="new-phone" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>Address Line 1 *</label>
                                    <input type="text" id="new-address-line-1" class="form-control" placeholder="House/Flat No, Building Name, Street" required>
                                </div>
                                <div class="mb-3">
                                    <label>Address Line 2</label>
                                    <input type="text" id="new-address-line-2" class="form-control" placeholder="Landmark, Area">
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label>City *</label>
                                        <input type="text" id="new-city" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>State *</label>
                                        <input type="text" id="new-state" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Postal Code *</label>
                                        <input type="text" id="new-postal-code" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Address Type</label>
                                        <select id="new-address-type" class="form-control">
                                            <option value="home">Home</option>
                                            <option value="work">Work</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Country</label>
                                        <input type="text" id="new-country" class="form-control" value="India">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>
                                        <input type="checkbox" id="new-is-default"> Set as default address
                                    </label>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-success" id="save-address-btn">
                                        <i class="fa fa-save"></i> Save Address
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="cancel-address-btn">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="checkout-content mt-4">
                            <a href="shop.php" class="content-btn">Continue Shopping</a>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary Section -->
                <div class="col-lg-6">
                    <div class="place-order">
                        <h4>Your Order</h4>
                        <div class="order-total">
                            <ul class="order-table">
                                <li>Products <span>Total</span></li>
                                <?php checkoutProds(); ?>
                                <li class="fw-normal">Subtotal <span><?php total_price(); ?></span></li>
                                <li class="total-price">Total <span><?php total_price(); ?></span></li>
                            </ul>
                            
                            <!-- Selected Address Display -->
                            <div id="selected-address-display" class="mb-3" style="display: none;">
                                <h6><i class="fa fa-map-marker"></i> Delivery Address:</h6>
                                <div id="selected-address-details" class="border p-3 bg-light rounded">
                                    <!-- Selected address will be displayed here -->
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label><b>Choose Payment Method:</b></label><br>
                                <label class="me-3"><input type="radio" name="payment_method" value="GPay" required> <img src="img1/gpay.png" height="24"> GPay</label>
                                <label class="me-3"><input type="radio" name="payment_method" value="Paytm"> <img src="img1/paytm.jpg" height="24"> Paytm</label>
                                <label class="me-3"><input type="radio" name="payment_method" value="Card"> <i class="fa fa-credit-card"></i> Card</label>
                                <label class="me-3"><input type="radio" name="payment_method" value="COD"> <i class="fa fa-money"></i> COD</label>
                            </div>
                            <div class="mb-3">
                                <label>Enter PIN (any 4-6 digits):</label>
                                <input type="password" name="fake_pin" class="form-control" maxlength="6" required>
                            </div>
                            
                            <!-- Hidden field for selected address -->
                            <input type="hidden" name="selected_address_id" id="selected-address-id" required>
                            
                            <div class="order-btn">
                                <button type="submit" name="pay_now" class="site-btn place-btn">Pay Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- Shopping Cart Section End -->


<?php
include('footer.php');
?>

<script>
// Address Management JavaScript
let addresses = [];
let selectedAddressId = null;

// Load addresses on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAddresses();
    
    // Event listeners
    document.getElementById('add-new-address-btn').addEventListener('click', showAddressForm);
    document.getElementById('save-address-btn').addEventListener('click', saveAddress);
    document.getElementById('cancel-address-btn').addEventListener('click', hideAddressForm);
    
    // Form validation
    document.querySelector('.checkout-form').addEventListener('submit', function(e) {
        if (!selectedAddressId) {
            e.preventDefault();
            alert('Please select a delivery address');
            return false;
        }
    });
});

function loadAddresses() {
    fetch('address_management.php?action=get_addresses')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                addresses = data.addresses;
                displayAddresses();
            } else {
                console.error('Failed to load addresses:', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function displayAddresses() {
    const addressesList = document.getElementById('addresses-list');
    
    if (addresses.length === 0) {
        addressesList.innerHTML = `
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> No saved addresses found. Please add a delivery address.
            </div>
        `;
        return;
    }
    
    let html = '<h6>Select Delivery Address:</h6>';
    
    addresses.forEach(address => {
        const isDefault = address.is_default == 1;
        
        html += `
            <div class="address-option ${isDefault ? 'default-address' : ''}">
                <label class="address-container" for="address_${address.id}">
                    <input type="radio" name="delivery_address" value="${address.id}" 
                           id="address_${address.id}" ${isDefault ? 'checked' : ''} 
                           onchange="selectAddress(${address.id})">
                    <div class="address-details">
                        <div class="address-header">
                            <span class="recipient-name">${address.full_name}</span>
                            ${isDefault ? '<span class="default-text">Primary</span>' : ''}
                        </div>
                        <div class="address-text">
                            ${address.address_line_1}<br>
                            ${address.address_line_2 ? address.address_line_2 + '<br>' : ''}
                            ${address.city}, ${address.state} ${address.postal_code}<br>
                            Phone: ${address.phone}
                        </div>
                    </div>
                    <div class="address-actions">
                        <button type="button" class="btn btn-sm btn-link text-muted" 
                                onclick="event.stopPropagation(); deleteAddress(${address.id})" 
                                title="Delete Address">
                            <i class="fa fa-trash"></i>
                        </button>
                        ${!isDefault ? `
                            <button type="button" class="btn btn-sm btn-link text-muted" 
                                    onclick="event.stopPropagation(); setDefaultAddress(${address.id})" 
                                    title="Set as Primary">
                                <i class="fa fa-star-o"></i>
                            </button>
                        ` : '<i class="fa fa-star text-warning" title="Primary Address"></i>'}
                    </div>
                </label>
            </div>
        `;
    });
    
    addressesList.innerHTML = html;
    
    // Auto-select default address
    const defaultAddress = addresses.find(addr => addr.is_default == 1);
    if (defaultAddress) {
        selectAddress(defaultAddress.id);
    }
}

function selectAddress(addressId) {
    selectedAddressId = addressId;
    document.getElementById('selected-address-id').value = addressId;
    
    const selectedAddress = addresses.find(addr => addr.id == addressId);
    if (selectedAddress) {
        const displayDiv = document.getElementById('selected-address-display');
        const detailsDiv = document.getElementById('selected-address-details');
        
        detailsDiv.innerHTML = `
            <strong>${selectedAddress.full_name}</strong> 
            <span class="badge badge-primary">${selectedAddress.address_type.toUpperCase()}</span><br>
            ${selectedAddress.address_line_1}<br>
            ${selectedAddress.address_line_2 ? selectedAddress.address_line_2 + '<br>' : ''}
            ${selectedAddress.city}, ${selectedAddress.state} ${selectedAddress.postal_code}<br>
            <i class="fa fa-phone"></i> ${selectedAddress.phone}
        `;
        
        displayDiv.style.display = 'block';
    }
}

function showAddressForm() {
    document.getElementById('new-address-form').style.display = 'block';
    document.getElementById('add-new-address-btn').style.display = 'none';
}

function hideAddressForm() {
    document.getElementById('new-address-form').style.display = 'none';
    document.getElementById('add-new-address-btn').style.display = 'block';
    clearAddressForm();
}

function clearAddressForm() {
    const fields = ['new-full-name', 'new-phone', 'new-address-line-1', 'new-address-line-2', 
                   'new-city', 'new-state', 'new-postal-code', 'new-country'];
    fields.forEach(field => {
        document.getElementById(field).value = '';
    });
    document.getElementById('new-address-type').value = 'home';
    document.getElementById('new-is-default').checked = false;
}

function saveAddress() {
    const formData = new FormData();
    formData.append('action', 'add_address');
    formData.append('address_type', document.getElementById('new-address-type').value);
    formData.append('full_name', document.getElementById('new-full-name').value);
    formData.append('phone', document.getElementById('new-phone').value);
    formData.append('address_line_1', document.getElementById('new-address-line-1').value);
    formData.append('address_line_2', document.getElementById('new-address-line-2').value);
    formData.append('city', document.getElementById('new-city').value);
    formData.append('state', document.getElementById('new-state').value);
    formData.append('postal_code', document.getElementById('new-postal-code').value);
    formData.append('country', document.getElementById('new-country').value);
    if (document.getElementById('new-is-default').checked) {
        formData.append('is_default', '1');
    }
    
    fetch('address_management.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            hideAddressForm();
            loadAddresses(); // Reload addresses
            alert('Address added successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving address');
    });
}

function deleteAddress(addressId) {
    if (!confirm('Are you sure you want to delete this address?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete_address');
    formData.append('address_id', addressId);
    
    fetch('address_management.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            loadAddresses(); // Reload addresses
            alert('Address deleted successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting address');
    });
}

function setDefaultAddress(addressId) {
    const formData = new FormData();
    formData.append('action', 'set_default');
    formData.append('address_id', addressId);
    
    fetch('address_management.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            loadAddresses(); // Reload addresses
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error setting default address');
    });
}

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
if (isset($_POST['pay_now'])) {
    // Mock payment processing
    $method = $_POST['payment_method'];
    $pin = $_POST['fake_pin'];
    $selected_address_id = intval($_POST['selected_address_id'] ?? 0);
    $user_id = $_SESSION['user_id'] ?? 0;
    $amount = 0;
    $order_id = 0;
    
    if (!isset($_SESSION['customer_email']) || $_SESSION['customer_email'] == 'unset') {
        echo "<script>alert('Please log in first.');</script>";
        echo "<script>window.open('login.php','_self');</script>";
        exit;
    }
    
    if (!$selected_address_id) {
        echo "<script>alert('Please select a delivery address.');</script>";
        exit;
    }
    
    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user_query = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user_query = mysqli_query($conn, $get_user_query);
    
    if ($run_user_query && mysqli_num_rows($run_user_query) > 0) {
        $user_row = mysqli_fetch_assoc($run_user_query);
        $user_id = $user_row['id'];
        
        // Verify address belongs to user
        $address_check = "SELECT id FROM user_addresses WHERE id = $selected_address_id AND user_id = $user_id";
        $address_result = mysqli_query($conn, $address_check);
        
        if (!$address_result || mysqli_num_rows($address_result) == 0) {
            echo "<script>alert('Invalid delivery address selected.');</script>";
            exit;
        }
        
        // Calculate total from cart
        $get_items = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $run_items = mysqli_query($conn, $get_items);
        $total_q = 0;
        $final_price = 0;
        
        if ($run_items) {
            while ($row_items = mysqli_fetch_array($run_items)) {
                $p_id = $row_items['product_id'];
                $pro_qty = $row_items['qty'];

                $get_item = "SELECT * FROM products WHERE id = '$p_id'";
                $run_item = mysqli_query($conn, $get_item);

                if ($run_item) {
                    while ($row_item = mysqli_fetch_array($run_item)) {
                        $pro_price = $row_item['price'];
                        $total_q += $pro_qty;
                        $pro_total_p = $pro_price * $pro_qty;
                        $final_price += $pro_total_p;
                    }
                }
            }
        }
        
        // Insert order with delivery address
        $order_query = "INSERT INTO orders (user_id, delivery_address_id, product_id, size, colour, quantity, price) VALUES ($user_id, $selected_address_id, 1, 'M', 'Red', $total_q, $final_price)";
        $run_order = mysqli_query($conn, $order_query);
        
        if ($run_order) {
            $order_id = mysqli_insert_id($conn);
            $payment_query = "INSERT INTO payments (order_id, payment_method, amount, payment_status, fake_pin) VALUES ($order_id, '$method', $final_price, 'Success', '$pin')";
            mysqli_query($conn, $payment_query);
            
            // Clear cart
            $cart_clear = "DELETE FROM cart WHERE user_id = '$user_id'";
            mysqli_query($conn, $cart_clear);
            
            echo "<div class='alert alert-success text-center'><h4>Payment Successful!</h4><p>Your order has been placed and will be delivered to your selected address. Thank you for shopping with ClothGPT.</p></div>";
            echo "<script>setTimeout(function(){ window.open('account.php?orders','_self'); }, 3000);</script>";
        } else {
            echo "<div class='alert alert-danger text-center'><h4>Payment Failed!</h4><p>There was an error processing your order.</p></div>";
        }
    } else {
        echo "<script>alert('User not found.');</script>";
        echo "<script>window.open('login.php','_self');</script>";
    }
}
?>