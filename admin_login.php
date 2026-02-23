<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_email'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Hash password with SHA2 (256) to match DB
    $hashed_password = hash('sha256', $password);

    $result = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' AND password='$hashed_password'");
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin'] = explode('@', $admin['email'])[0]; // display name
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Store Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { font-family:'Segoe UI'; background: linear-gradient(135deg, #fceaff, #e0f7fa); margin:0; padding:0; display:flex; justify-content:center; align-items:center; height:100vh; }
.login-box { background:#ffffffcc; padding:40px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); width:350px; text-align:center; }
.login-box h2 { color:#6a1b9a; margin-bottom:30px; }
.login-box input { width:100%; padding:10px; margin:10px 0; border-radius:10px; border:1px solid #ccc; }
.login-box button { width:100%; padding:10px; border:none; border-radius:20px; background:#ba68c8; color:white; cursor:pointer; transition:0.3s; }
.login-box button:hover { background:#9c27b0; }
.error { color:red; margin-top:10px; }
.credentials { margin-top:20px; font-size:14px; color:#555; background:#f3f3f3; padding:10px; border-radius:10px; }
.credentials b { color:#6a1b9a; }
</style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <form method="post" action="admin_login.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <div class="credentials">
        <p>Use these credentials to login:</p>
        <p>Email: <b>admin@gmail.com</b></p>
        <p>Password: <b>gpkmc12345</b></p>
    </div>
</div>

</body>
</html>
