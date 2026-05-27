<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Account";
include("db.php");
include("functions.php");
include("header.php");

// Ensure session is started after output buffering
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <span>Account</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- #content Begin -->

<div class="container">
    <div class="insider row">
        <div class="col-md-3 col-8" style="padding: 20px 0;">
            <?php

            include("sidebar.php");

            ?>

        </div>

        <div class="col-md-8 col-10" style="padding:20px 0">


            <?php

            if (isset($_GET['orders'])) {
                echo " <h4 class='card' style='text-align: center; margin: 0 0 30px 0;font-weight:600;padding:10px 0 '>My Orders</h4>";

                include("orders.php");
            }

            if (isset($_GET['addresses'])) {
                echo " <h4 class='card' style='text-align: center; margin: 0 0 30px 0;font-weight:600;padding:10px 0 '>My Addresses</h4>";
            
                include("user_addresses.php");
            }

            if (isset($_GET['details'])) {
                echo " <h4 class='card' style='text-align: center; margin: 0 0 30px 0;font-weight:600;padding:10px 0 '>Account Details </h4>";
            
                include("details.php");
            }
            ?>


        </div>
    </div>
</div>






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