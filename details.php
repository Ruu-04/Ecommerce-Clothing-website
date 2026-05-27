<?php
$active = "Details";
global $conn;

if (isset($_GET['details']) && isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') {
    $user_email = $_SESSION['customer_email'];
    
    // Get user info from users table using email
    $get_user = "SELECT * FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $cname = $user_row['username'];
        $cemail = $user_row['email'];
        $ccontact = 'Not provided'; // Default since users table might not have these fields
        $caddress = 'Not provided';
        
        echo "<div class='col-md-6 col-12' style='margin:0px auto'>
        <div class='bg-light text-dark' style='border:solid #e5e5e5 0.2px; padding: 10px 40px'> 
                <div class='ci-text'>
                    <span style='font-size:large;font-weight:600'>Username</span>
                    <p style='text-align:center'>$cname</p>
                </div>
                <div class='ci-text'>
                    <span style='font-size:large;font-weight:600'>Email</span>
                    <p style='text-align:center'>$cemail</p>
                </div>
                <div class='ci-text'>
                    <span style='font-size:large;font-weight:600'>Contact</span>
                    <p style='text-align:center'>$ccontact</p>
                </div>
                <div class='ci-text'>
                    <span style='font-size:large;font-weight:600'>Address</span>
                    <p style='text-align:center'>$caddress</p>
                </div>        
             </div>
        </div>";
    } else {
        echo "<div class='alert alert-warning'>User details not found. Please log in again.</div>";
    }
} else {
    echo "<div class='alert alert-info'>Please log in to view your details.</div>";
}
?>