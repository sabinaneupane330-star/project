<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");
$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validations
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {
            // Hash password
            $hashed_pw = hash("sha256", $password);
            $insert = mysqli_query($conn, "INSERT INTO users (full_name, email, password) VALUES ('$username','$email','$hashed_pw')");
            if ($insert) {
                $success = "Registration successful! Redirecting to login...";
                header("refresh:2; url=login.php");
            } else {
                $error = "Database error! Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Store Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            background: linear-gradient(135deg,#fceaff,#e0f7fa);
            font-family:'Segoe UI';
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .register-box {
            background:#ffffffdd;
            padding:40px;
            border-radius:20px;
            width:350px;
            box-shadow:0 20px 40px rgba(186,104,200,0.35);
            text-align:center;
        }

        .register-box img {
            width:80px;
            margin-bottom:15px;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { filter: drop-shadow(0 0 10px rgba(255,105,180,0.6)); }
            to { filter: drop-shadow(0 0 25px rgba(138,43,226,0.9)); }
        }

        h2 { color:#6a1b9a; margin-bottom:25px; }

        input {
            width:100%;
            padding:12px;
            margin:10px 0;
            border-radius:25px;
            border:1px solid #ccc;
            font-size:14px;
        }

        button {
            width:100%;
            padding:12px;
            border:none;
            border-radius:25px;
            background:#ba68c8;
            color:white;
            font-size:15px;
            cursor:pointer;
            transition: all 0.3s;
        }

        button:hover { background:#9c27b0; transform: scale(1.05); }

        .toggle-pass {
            font-size:12px;
            color:#6a1b9a;
            cursor:pointer;
            user-select:none;
            margin-bottom:10px;
            display:inline-block;
        }

        .error { color:red; font-size:14px; margin-top:5px; }
        .success { color:green; font-size:14px; margin-top:5px; }

        a { color:#6a1b9a; text-decoration:none; font-weight:bold; display:block; margin-top:10px; }

    </style>
</head>
<body>

<div class="register-box">
    <img src="img/logo.png" alt="Logo">
    <h2>Create an Account</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" id="password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" id="confirm_password" required>
        <span class="toggle-pass" onclick="togglePassword()">👁 Show/Hide Password</span>
        <button name="register">Register</button>
    </form>

    <a href="login.php">← Back to Login</a>
</div>

<script>
    function togglePassword() {
        var pw = document.getElementById("password");
        var cpw = document.getElementById("confirm_password");
        if (pw.type === "password") {
            pw.type = "text";
            cpw.type = "text";
        } else {
            pw.type = "password";
            cpw.type = "password";
        }
    }
</script>

</body>
</html>
