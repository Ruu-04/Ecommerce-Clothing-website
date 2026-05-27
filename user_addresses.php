<?php
$active = "Addresses";
global $conn;

if (isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') {
    $user_email = $_SESSION['customer_email'];
    
    // Get user_id from users table using email
    $get_user = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $user_id = $user_row['id'];
        
        // Get user addresses
        $get_addresses = "SELECT * FROM user_addresses WHERE user_id = '$user_id' ORDER BY is_default DESC, created_at DESC";
        $run_addresses = mysqli_query($conn, $get_addresses);
        
        echo "<div class='container'>
            <div class='row'>
                <div class='col-12'>
                    <div class='d-flex justify-content-between align-items-center mb-4'>
                        <h4><i class='fa fa-map-marker'></i> My Addresses</h4>
                        <button class='btn btn-primary' onclick='showAddAddressModal()'>
                            <i class='fa fa-plus'></i> Add New Address
                        </button>
                    </div>
                </div>
            </div>";
        
        if ($run_addresses && mysqli_num_rows($run_addresses) > 0) {
            echo "<div class='row'>";
            while ($address = mysqli_fetch_assoc($run_addresses)) {
                $badgeClass = $address['address_type'] === 'home' ? 'success' : ($address['address_type'] === 'work' ? 'primary' : 'secondary');
                $isDefault = $address['is_default'] == 1;
                
                echo "<div class='col-md-6 mb-4'>
                    <div class='card address-card h-100'>
                        <div class='card-body'>
                            <div class='d-flex justify-content-between align-items-start mb-2'>
                                <div>
                                    <h6 class='card-title mb-1'>{$address['full_name']}</h6>
                                    <span class='badge badge-{$badgeClass}'>{$address['address_type']}</span>";
                
                if ($isDefault) {
                    echo " <span class='badge badge-warning ms-1'>DEFAULT</span>";
                }
                
                echo "      </div>
                                <div class='dropdown'>
                                    <button class='btn btn-sm btn-outline-secondary' type='button' onclick='toggleAddressMenu({$address['id']})'>
                                        <i class='fa fa-ellipsis-v'></i>
                                    </button>
                                    <div class='dropdown-menu' id='menu-{$address['id']}' style='display: none;'>
                                        <a class='dropdown-item' href='#' onclick='editAddress({$address['id']})'>
                                            <i class='fa fa-edit'></i> Edit
                                        </a>";
                
                if (!$isDefault) {
                    echo "              <a class='dropdown-item' href='#' onclick='setDefaultAddress({$address['id']})'>
                                            <i class='fa fa-star'></i> Set as Default
                                        </a>";
                }
                
                echo "              <a class='dropdown-item text-danger' href='#' onclick='deleteAddress({$address['id']})'>
                                            <i class='fa fa-trash'></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class='address-details'>
                                <p class='mb-1'><strong>Address:</strong></p>
                                <p class='mb-1'>{$address['address_line_1']}</p>";
                
                if ($address['address_line_2']) {
                    echo "          <p class='mb-1'>{$address['address_line_2']}</p>";
                }
                
                echo "          <p class='mb-1'>{$address['city']}, {$address['state']} {$address['postal_code']}</p>
                                <p class='mb-1'><i class='fa fa-phone'></i> {$address['phone']}</p>
                            </div>
                        </div>
                    </div>
                </div>";
            }
            echo "</div>";
        } else {
            echo "<div class='row'>
                <div class='col-12'>
                    <div class='alert alert-info text-center'>
                        <i class='fa fa-info-circle'></i> No addresses found. Add your first address to get started.
                    </div>
                </div>
            </div>";
        }
        
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger'>User not found.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Please log in to view your addresses.</div>";
}
?>

<!-- Add Address Modal -->
<div class="modal fade" id="addressModal" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addressModalTitle">Add New Address</h5>
                <button type="button" class="btn-close" onclick="hideAddressModal()">×</button>
            </div>
            <div class="modal-body">
                <form id="addressForm">
                    <input type="hidden" id="addressId" value="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name *</label>
                            <input type="text" id="fullName" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Phone Number *</label>
                            <input type="tel" id="phone" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Address Line 1 *</label>
                        <input type="text" id="addressLine1" class="form-control" placeholder="House/Flat No, Building Name, Street" required>
                    </div>
                    <div class="mb-3">
                        <label>Address Line 2</label>
                        <input type="text" id="addressLine2" class="form-control" placeholder="Landmark, Area">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>City *</label>
                            <input type="text" id="city" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>State *</label>
                            <input type="text" id="state" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Postal Code *</label>
                            <input type="text" id="postalCode" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Address Type</label>
                            <select id="addressType" class="form-control">
                                <option value="home">Home</option>
                                <option value="work">Work</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Country</label>
                            <input type="text" id="country" class="form-control" value="India">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>
                            <input type="checkbox" id="isDefault"> Set as default address
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="hideAddressModal()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveAddress()">Save Address</button>
            </div>
        </div>
    </div>
</div>

<script>
function showAddAddressModal() {
    document.getElementById('addressModalTitle').textContent = 'Add New Address';
    document.getElementById('addressId').value = '';
    document.getElementById('addressForm').reset();
    document.getElementById('country').value = 'India';
    document.getElementById('addressModal').style.display = 'block';
}

function hideAddressModal() {
    document.getElementById('addressModal').style.display = 'none';
}

function saveAddress() {
    const formData = new FormData();
    formData.append('action', 'add_address');
    formData.append('address_type', document.getElementById('addressType').value);
    formData.append('full_name', document.getElementById('fullName').value);
    formData.append('phone', document.getElementById('phone').value);
    formData.append('address_line_1', document.getElementById('addressLine1').value);
    formData.append('address_line_2', document.getElementById('addressLine2').value);
    formData.append('city', document.getElementById('city').value);
    formData.append('state', document.getElementById('state').value);
    formData.append('postal_code', document.getElementById('postalCode').value);
    formData.append('country', document.getElementById('country').value);
    if (document.getElementById('isDefault').checked) {
        formData.append('is_default', '1');
    }
    
    fetch('address_management.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            hideAddressModal();
            location.reload(); // Reload page to show new address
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
            location.reload();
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
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error setting default address');
    });
}

function toggleAddressMenu(addressId) {
    const menu = document.getElementById('menu-' + addressId);
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

// Close menus when clicking outside
document.addEventListener('click', function(event) {
    const menus = document.querySelectorAll('.dropdown-menu');
    menus.forEach(menu => {
        if (!menu.contains(event.target) && !event.target.closest('.btn')) {
            menu.style.display = 'none';
        }
    });
});
</script>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1050;
}

.modal-dialog {
    position: relative;
    margin: 5% auto;
    max-width: 800px;
}

.modal-content {
    background-color: #fff;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.modal-body {
    padding: 1rem;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 1rem;
    border-top: 1px solid #dee2e6;
    gap: 0.5rem;
}

.btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
}

.dropdown {
    position: relative;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    z-index: 1000;
    min-width: 10rem;
    padding: 0.5rem 0;
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.dropdown-item {
    display: block;
    width: 100%;
    padding: 0.25rem 1rem;
    clear: both;
    font-weight: 400;
    color: #212529;
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    cursor: pointer;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
}

.dropdown-item.text-danger {
    color: #dc3545;
}

.address-card:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.h-100 {
    height: 100%;
}
</style>