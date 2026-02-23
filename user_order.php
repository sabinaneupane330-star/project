<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "store_management");
if (!$conn) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];

/* ============================
   FETCH USER ORDERS
   ============================ */
$orders = mysqli_query($conn, "
    SELECT *
    FROM orders
    WHERE user_id = $user_id
    ORDER BY order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#f4f6f9;
}

header{
    background:#6a1b9a;
    padding:20px 40px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

header button{
    padding:8px 18px;
    border:none;
    border-radius:20px;
    background:#ba68c8;
    color:white;
    cursor:pointer;
}

.container{
    padding:40px;
}

.order-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:25px;
}

.order-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.pending{ background:#fff3cd; color:#856404; }
.completed{ background:#d4edda; color:#155724; }
.cancelled{ background:#f8d7da; color:#721c24; }

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th, td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
}

th{
    background:#f1e1f7;
}
</style>
</head>

<body>

<header>
    <h2>My Orders</h2>
    <button onclick="window.location.href='user_dashboard.php'">Back</button>
</header>

<div class="container">

<?php if(mysqli_num_rows($orders) > 0){ 
    while($order = mysqli_fetch_assoc($orders)){ ?>

    <div class="order-card">

        <div class="order-header">
            <div>
                <strong>Order #<?= $order['order_id']; ?></strong><br>
                Date: <?= $order['order_date']; ?>
            </div>

            <div>
                <span class="status <?= strtolower($order['order_status']); ?>">
                    <?= ucfirst($order['order_status']); ?>
                </span>
            </div>
        </div>

        <p><strong>Total:</strong> Rs. <?= $order['total_amount']; ?></p>

        <!-- ORDER ITEMS -->
        <table>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>

            <?php
            $items = mysqli_query($conn, "
                SELECT 
                    p.name,
                    oi.quantity,
                    oi.price
                FROM order_items oi
                JOIN products p ON oi.product_id = p.product_id
                WHERE oi.order_id = {$order['order_id']}
            ");

            while($item = mysqli_fetch_assoc($items)){ ?>
            <tr>
                <td><?= htmlspecialchars($item['name']); ?></td>
                <td><?= $item['quantity']; ?></td>
                <td>Rs. <?= $item['price']; ?></td>
            </tr>
            <?php } ?>
        </table>

    </div>

<?php }} else { ?>

    <p style="text-align:center;">You have not placed any orders yet.</p>

<?php } ?>

</div>

</body>
</html>
