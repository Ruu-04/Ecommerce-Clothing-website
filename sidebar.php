<?php 
global $conn;

if (isset($_SESSION['customer_email']) && $_SESSION['customer_email'] != 'unset') {
    $user_email = $_SESSION['customer_email'];
    
    // Get user info from users table using email
    $get_user = "SELECT * FROM users WHERE email = '" . mysqli_real_escape_string($conn, $user_email) . "'";
    $run_user = mysqli_query($conn, $get_user);
    
    if ($run_user && mysqli_num_rows($run_user) > 0) {
        $user_row = mysqli_fetch_assoc($run_user);
        $cname = $user_row['username'];
        $cimage = 'default-avatar.png'; // Default image since users table might not have image field
    } else {
        $cname = 'Guest User';
        $cimage = 'default-avatar.png';
    }
} else {
    $cname = 'Guest User';
    $cimage = 'default-avatar.png';
}
?>


<div class="card">
        <img class="card-img-top" src="img/customer/<?php echo $cimage ?>" alt="<?php echo $cname ?>" style="width:100%">
        <h4 style="text-align: center;padding:15px 0">
        <?php echo $cname ?>
        </h4>

        <div class="card-body" style="border-top:0.2px solid #e9e9e9 ;">

            <ul class="list-group">
                <li class="list-group-item" <?php if (isset($_GET['orders'])) {
                                              echo  "style = 'background-color:#fe4231'";
                                            } ?>>

                    <a href="account.php?orders">

                        <i class="fa fa-list"></i> My Orders

                    </a>

                </li>
                
                <li class="list-group-item" <?php if (isset($_GET['addresses'])) {
                                              echo  "style = 'background-color:#fe4231'";
                                            } ?>>

                    <a href="account.php?addresses">

                        <i class="fa fa-map-marker"></i> My Addresses

                    </a>

                </li>

                <li class="list-group-item" <?php if (isset($_GET['details'])) {
                                                echo  "style = 'background-color:#fe4231'";
                                            } ?>>

                    <a href="account.php?details">

                        <i class="fa fa-bolt"></i> My Details

                    </a>

                </li>
                
            </ul>

        </div>
    </div>