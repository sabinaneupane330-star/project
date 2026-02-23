<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get product name from URL
$productName = $_GET['product'] ?? '';
if (!$productName) {
    echo "No product selected!";
    exit;
}

// Fetch product price from database
$productQuery = mysqli_query($conn, "SELECT * FROM products WHERE name='".mysqli_real_escape_string($conn, $productName)."' LIMIT 1");
if(mysqli_num_rows($productQuery) == 0){
    echo "Product not found!";
    exit;
}
$product = mysqli_fetch_assoc($productQuery);
$totalPrice = $product['price'];

// Fetch user info from database
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE user_id=".$_SESSION['user_id']);
$user = mysqli_fetch_assoc($userQuery);
$username = $user['full_name'];
$userEmail = $user['email'];
$userPhone = $user['phone'] ?? '';

// Handle order submission
$orderCompleted = false;
if (isset($_POST['confirm_order'])) {
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    // Update user's phone in DB
    mysqli_query($conn, "UPDATE users SET phone='$phone' WHERE user_id=".$_SESSION['user_id']);

    // Insert order into DB
    mysqli_query($conn, "INSERT INTO orders (user_id, total_amount, order_status) VALUES (".$_SESSION['user_id'].", $totalPrice, 'Pending')");
    $order_id = mysqli_insert_id($conn);

    // Insert order item
    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, ".$product['product_id'].", 1, ".$product['price'].")");

    // Remove product from cart session if exists
    if(isset($_SESSION['cart'][$product['product_id']])){
        unset($_SESSION['cart'][$product['product_id']]);
    }

    $orderCompleted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Buy Product | Store Management</title>
<style>
body { font-family:'Segoe UI'; background:#f0f0f0; padding:30px; }
.container { max-width:500px; margin:auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); text-align:center; }
h2 { color:#6a1b9a; text-align:center; margin-bottom:20px; }
label { display:block; margin:10px 0 5px; font-weight:bold; }
input { width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-bottom:15px; }
button { padding:12px 20px; border:none; border-radius:20px; background:#ba68c8; color:white; cursor:pointer; width:100%; font-size:16px; margin-bottom:10px; }
button:hover { background:#9c27b0; }
.success-msg { background:#e8f5e9; color:#388e3c; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:bold; }
.btn-container { display:flex; gap:10px; flex-direction:column; }
</style>
</head>
<body>

<div class="container">
    <?php if($orderCompleted): ?>
        <div class="success-msg">
            ✅ Purchase Successful!<br>
            Product: <?php echo htmlspecialchars($productName); ?><br>
            Total: Rs. <?php echo number_format($totalPrice,2); ?><br>
            Payment: Cash on Delivery
        </div>
        <div class="btn-container">
            <button onclick="window.location.href='orders.php'">Your Orders</button>
            <button onclick="window.location.href='user_dashboard.php'">Back to Shop</button>
        </div>
    <?php else: ?>
        <h2>Confirm Your Order</h2>
        <form method="post">
            <label>Product</label>
            <input type="text" value="<?php echo htmlspecialchars($productName); ?>" readonly>

            <label>Total Price (Rs.)</label>
            <input type="text" value="<?php echo number_format($totalPrice,2); ?>" readonly>

            <label>Name</label>
            <input type="text" value="<?php echo htmlspecialchars($username); ?>" readonly>

            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($userEmail); ?>" readonly>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($userPhone); ?>" placeholder="Enter phone number" required>

            <label>Location / Address</label>
            <input type="text" name="location" placeholder="Enter your address" required>

            <label>Payment Mode</label>
            <input type="text" value="Cash on Delivery" readonly>

            <button type="submit" name="confirm_order">Confirm Order</button>
        </form>
        <button onclick="window.location.href='user_dashboard.php'">Back to Shop</button>
    <?php endif; ?>
</div>

</body>
</html>
