<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('db.php');

$error = '';
if (isset($_POST['login'])) {
	$log_email = trim($_POST['cemail']);
	$log_pass = trim($_POST['password']);
	$sel_user = "SELECT * FROM users WHERE email = '$log_email' AND password = '$log_pass'";
	$run_sel_user = mysqli_query($conn, $sel_user);
	if ($run_sel_user && mysqli_num_rows($run_sel_user) === 1) {
		$user = mysqli_fetch_assoc($run_sel_user);
		$_SESSION['user_id'] = $user['id'];
		$_SESSION['customer_email'] = $user['email'];
		header('Location: index.php?stat=1');
		exit();
	} else {
		$error = 'Invalid email or password.';
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>ClothGPT User Login</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<style>
		body { background: #f8f9fa; }
		.login-container { max-width: 400px; margin: 80px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
	</style>
</head>
<body>
<div class="login-container">
	<h2 class="text-center mb-4">ClothGPT User Login</h2>
	<?php if ($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
	<form method="post">
		<div class="form-group mb-3">
			<label>Email</label>
			<input type="email" name="cemail" class="form-control" required>
		</div>
		<div class="form-group mb-3">
			<label>Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<button type="submit" name="login" class="btn btn-primary w-100">Login</button>
	</form>
	<div class="mt-3 text-center">
		<a href="register.php">Don't have an account? Register</a>
	</div>
</div>
</body>
</html>
<?php


