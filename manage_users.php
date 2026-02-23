<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f4f6f9;
}

/* HEADER */
header{
    background:#6a1b9a;
    padding:20px 30px;
    color:white;
}

/* NAVIGATION */
.admin-nav{
    display:flex;
    gap:15px;
    margin-top:15px;
}

.admin-nav a{
    text-decoration:none;
    padding:10px 20px;
    border-radius:30px;
    background:#ba68c8;
    color:white;
    font-weight:600;
    transition:0.3s;
}

.admin-nav a:hover{
    background:#8e24aa;
    transform:translateY(-2px);
}

.admin-nav a.active{
    background:#4a0072;
}

/* CONTENT */
.container{
    padding:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    max-width:600px;
}
</style>
</head>

<body>

<header>
    <h2>Admin Dashboard</h2>

    <!-- ADMIN MENU -->
    <div class="admin-nav">
        <a href="admin_dashboard.php" class="<?= $currentPage=='admin_dashboard.php'?'active':'' ?>">Dashboard</a>
        <a href="manage_users.php" class="<?= $currentPage=='manage_users.php'?'active':'' ?>">Users</a>
        <a href="manage_orders.php" class="<?= $currentPage=='manage_orders.php'?'active':'' ?>">Orders</a>
        <a href="manage_products.php" class="<?= $currentPage=='manage_products.php'?'active':'' ?>">Products</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <h3>Welcome Admin 👋</h3>
        <p>
            Use the menu above to manage users, orders, and products.
        </p>
        <ul>
            <li>👤 Manage registered users</li>
            <li>📦 View and process orders</li>
            <li>🛒 Add, edit and delete products</li>
        </ul>
    </div>
</div>

</body>
</html>
