<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");

// Check if admin is logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch admin info
$admin_email = $_SESSION['admin_email'];
$admin_res = mysqli_query($conn, "SELECT * FROM admins WHERE email='$admin_email'");
$admin = mysqli_fetch_assoc($admin_res);

// Fetch users
$users = mysqli_query($conn, "SELECT * FROM users WHERE deleted_at is null ORDER BY user_id DESC");

// Fetch products
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");

// Fetch orders with user info and total items
$orders = mysqli_query($conn, "
    SELECT 
        o.order_id, u.full_name, u.email, u.address, u.city, u.state,
        o.total_amount, o.order_status, o.order_date,
        COUNT(oi.order_item_id) AS total_items
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.user_id
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    GROUP BY o.order_id
    ORDER BY o.order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Store Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { margin:0; font-family:'Segoe UI'; background:#f0f0f0; }
header { background:#ffffffcc; padding:15px 30px; display:flex; justify-content: space-between; align-items:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); position: sticky; top:0; z-index:100;}
header h2 { color:#6a1b9a; margin:0; }
header .nav-buttons button { margin-left:10px; padding:8px 15px; border:none; border-radius:20px; background:#ba68c8; color:white; cursor:pointer; transition:0.3s; }
header .nav-buttons button:hover { background:#9c27b0; }

.container { padding:40px 20px; }
h2.section-title { text-align:center; color:#6a1b9a; margin-bottom:30px; }

table { width:100%; border-collapse:collapse; margin-top:20px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:left; }
th { background:#ba68c8; color:white; }

footer { background:#ffffffcc; text-align:center; padding:25px; margin-top:50px; }
.support a { color:#6a1b9a; text-decoration:none; font-weight:bold; }
</style>
</head>
<body>
<header>
<h2>Welcome, <?php echo htmlspecialchars($admin['email']); ?>!</h2>
<?php include("admin_dashboard_header.php"); ?>

</header>

<div class="container">

<!-- USERS -->
<h2 class="section-title" id="users-section">Users</h2>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>City</th><th>State</th>
</tr>
<?php while($user = mysqli_fetch_assoc($users)): ?>
<tr>
    <td><?php echo $user['user_id']; ?></td>
    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
    <td><?php echo htmlspecialchars($user['email']); ?></td>
    <td><?php echo htmlspecialchars($user['phone']); ?></td>
    <td><?php echo htmlspecialchars($user['address']); ?></td>
    <td><?php echo htmlspecialchars($user['city']); ?></td>
    <td><?php echo htmlspecialchars($user['state']); ?></td>
</tr>
<?php endwhile; ?>
</table>

<!-- ORDERS -->
<h2 class="section-title" id="orders-section">Orders</h2>
<table>
<tr>
    <th>Order ID</th><th>User</th><th>Email</th><th>Location</th><th>Total Items</th><th>Total Price</th><th>Status</th><th>Date</th>
</tr>
<?php while($order = mysqli_fetch_assoc($orders)): ?>
<tr>
    <td><?php echo $order['order_id']; ?></td>
    <td><?php echo htmlspecialchars($order['full_name']); ?></td>
    <td><?php echo htmlspecialchars($order['email']); ?></td>
    <td><?php echo htmlspecialchars($order['address'] . ', ' . $order['city'] . ', ' . $order['state']); ?></td>
    <td><?php echo $order['total_items']; ?></td>
    <td><?php echo number_format($order['total_amount'],2); ?></td>
    <td><?php echo htmlspecialchars($order['order_status']); ?></td>
    <td><?php echo $order['order_date']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<!-- PRODUCTS -->
<h2 class="section-title" id="products-section">All Products</h2>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Image</th>
</tr>
<?php while($prod = mysqli_fetch_assoc($products)): ?>
<tr>
    <td><?php echo $prod['product_id']; ?></td>
    <td><?php echo htmlspecialchars($prod['name']); ?></td>
    <td><?php echo htmlspecialchars($prod['description']); ?></td>
    <td><?php echo number_format($prod['price'],2); ?></td>
    <td><?php echo $prod['stock']; ?></td>
    <td><?php echo htmlspecialchars($prod['image']); ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>

<footer>
<p class="support">
📧 Support:
<a href="mailto:shayankagurung5@gmail.com">shayankagurung5@gmail.com</a> |
<a href="mailto:sabinaneupane330@gmail.com">sabinaneupane330@gmail.com</a>
</p>
<p>© <?php echo date("Y"); ?> Store Management System</p>
</footer>

</body>
</html>
