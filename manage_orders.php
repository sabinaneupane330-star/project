<?php
/* ===============================
   SESSION START & ADMIN CHECK
   =============================== */
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit;
}

/* ===============================
   DATABASE CONNECTION
   =============================== */
$conn = mysqli_connect("localhost", "root", "", "store_management");
if (!$conn) {
    die("Database connection failed");
}

/* ===============================
   UPDATE ORDER STATUS
   =============================== */
if (isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['order_status']);

    mysqli_query(
        $conn,
        "UPDATE orders SET order_status='$status' WHERE order_id=$order_id"
    );

    header("Location: manage_orders.php");
    exit;
}

/* ===============================
   FETCH ORDERS WITH USER DETAILS
   =============================== */
$currentPage = basename($_SERVER['PHP_SELF']);

$orders = mysqli_query($conn, "
    SELECT 
        orders.order_id,
        orders.total_amount,
        orders.order_status,
        orders.order_date,
        users.full_name,
        users.email
    FROM orders
    JOIN users ON orders.user_id = users.user_id
    ORDER BY orders.order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders | Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#f4f6f9;
}

/* HEADER */
header{
    background:#6a1b9a;
    padding:25px 40px;
    color:white;
}

/* NAV */
.admin-nav{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.admin-nav a{
    text-decoration:none;
    padding:12px 26px;
    border-radius:30px;
    background:#ba68c8;
    color:white;
    font-weight:600;
}

.admin-nav a.active{
    background:#4a0072;
}

/* CONTENT */
.container{
    padding:40px;
}

h3{
    color:#4a0072;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th, td{
    padding:14px;
    border-bottom:1px solid #eee;
}

th{
    background:#ba68c8;
    color:white;
}

.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.pending{ background:#fff3cd; color:#856404; }
.completed{ background:#d4edda; color:#155724; }
.cancelled{ background:#f8d7da; color:#721c24; }
</style>
</head>

<body>

<header>
    <h2>Admin Dashboard</h2>
    <div class="admin-nav">
        <a href="admin_dashboard.php" class="<?= $currentPage=='admin_dashboard.php'?'active':'' ?>">Dashboard</a>
        <a href="manage_users.php" class="<?= $currentPage=='manage_users.php'?'active':'' ?>">Users</a>
        <a href="manage_orders.php" class="<?= $currentPage=='manage_orders.php'?'active':'' ?>">Orders</a>
        <a href="manage_products.php" class="<?= $currentPage=='manage_products.php'?'active':'' ?>">Products</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">

<h3>Orders List</h3>

<table>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Email</th>
    <th>Total Amount</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php if (mysqli_num_rows($orders) > 0) {
    while ($order = mysqli_fetch_assoc($orders)) { ?>
<tr>
    <td>#<?= $order['order_id']; ?></td>
    <td><?= htmlspecialchars($order['full_name']); ?></td>
    <td><?= htmlspecialchars($order['email']); ?></td>
    <td>Rs. <?= htmlspecialchars($order['total_amount']); ?></td>
    <td>
        <span class="status <?= strtolower($order['order_status']); ?>">
            <?= ucfirst($order['order_status']); ?>
        </span>
    </td>
    <td><?= $order['order_date']; ?></td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="6" style="text-align:center;">No orders found</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
