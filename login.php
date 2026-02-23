<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Store Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg,#fceaff,#e0f7fa);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-box {
            background: #ffffffdd;
            padding: 45px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(186,104,200,0.35);
            width: 330px;
        }

        .logo {
            width: 90px;
            margin-bottom: 15px;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { filter: drop-shadow(0 0 10px rgba(255,105,180,0.6)); }
            to { filter: drop-shadow(0 0 25px rgba(138,43,226,0.9)); }
        }

        h2 {
            color: #6a1b9a;
            margin-bottom: 25px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 30px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .admin-btn { background: #8e24aa; color:white; }
        .user-btn { background: #ba68c8; color:white; }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .back { margin-top: 20px; font-size: 14px; }
        .back a { color: #6a1b9a; text-decoration: none; font-weight: bold; }
    </style>
</head>

<body>

<div class="login-box">
    <img src="img/logo.png" class="logo" alt="Logo">
    <h2>Select Login Type</h2>

    <a href="admin_login.php"><button class="btn admin-btn">Login as Admin</button></a>
    <a href="user_login.php"><button class="btn user-btn">Login as User</button></a>

    <div class="back"><a href="index.php">← Back to Home</a></div>
</div>

</body>
</html>
