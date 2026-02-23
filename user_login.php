<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");
$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = hash("sha256", $_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_name'] = $row['full_name'];
        header("Location: user_dashboard.php");
        exit();
    } else {
        $error = "Invalid user credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body { background: linear-gradient(135deg,#fceaff,#e0f7fa); font-family:'Segoe UI'; display:flex; justify-content:center; align-items:center; height:100vh;}
        .box { background:#ffffffdd; padding:40px; border-radius:20px; width:350px; box-shadow:0 20px 40px rgba(186,104,200,0.35); text-align:center;}
        input,button { width:100%; padding:12px; margin:10px 0; border-radius:25px; border:none;}
        button { background:#ba68c8; color:white; cursor:pointer;}
        button:hover { background:#9c27b0; }
        .error { color:red; }
        a { text-decoration:none; color:#6a1b9a;}
    </style>
</head>

<body>
<div class="box">
    <img src="img/logo.png" width="80"><br><br>
    <h2>User Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <p class="error"><?php echo $error; ?></p>
    <a href="login.php">← Back</a>
</div>
</body>
</html>
