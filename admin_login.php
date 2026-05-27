<?php
// admin_login.php
session_start();
require_once 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin/dashboard/index.php');
            exit();
        } else {
            $error = 'Invalid password.';
        }
    } else {
        $error = 'Admin not found.';
    }
}

?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);?>
<!DOCTYPE html>
<html lang="en"></html> 
<head>
    <meta charset="UTF-8">
    <title>ClothGPT Admin Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background: #f8f9fa; }
        .login-container { max-width: 400px; margin: 80px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    </style>
</head>
<body>
<div class="login-container">
    <h2 class="text-center mb-4">ClothGPT Admin Login</h2>
    <?php if (isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
    <form method="post">
        <div class="form-group mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>