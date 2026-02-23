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
   DELETE PRODUCT
   =============================== */
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE product_id=$product_id");
    header("Location: manage_products.php");
    exit;
}

/* ===============================
   FETCH PRODUCTS
   =============================== */
$currentPage = basename($_SERVER['PHP_SELF']);
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products | Admin Dashboard</title>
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

/* NAVIGATION */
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
    text-align:left;
}

th{
    background:#ba68c8;
    color:white;
}

.action-btn{
    padding:6px 14px;
    border-radius:20px;
    text-decoration:none;
    font-size:13px;
    font-weight:bold;
}

.delete{
    background:#f8d7da;
    color:#721c24;
}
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

<h3>Products List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Price (Rs.)</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php if (mysqli_num_rows($products) > 0) {
    while ($product = mysqli_fetch_assoc($products)) { ?>
<tr>
    <td>#<?= $product['product_id']; ?></td>
    <td><?= htmlspecialchars($product['name']); ?></td>
    <td><?= htmlspecialchars($product['price']); ?></td>
    <td><?= htmlspecialchars($product['stock']); ?></td>
    <td>
        <a class="action-btn delete"
           href="manage_products.php?delete=<?= $product['product_id']; ?>"
           onclick="return confirm('Are you sure you want to delete this product?')">
           Delete
        </a>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="5" style="text-align:center;">No products found</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
