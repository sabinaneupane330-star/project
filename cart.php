<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

// Remove a single item
if (isset($_GET['remove'])) {
    $removeProduct = $_GET['remove'];
    foreach ($cart as $id => $item) {
        if ($item['name'] == $removeProduct) {
            unset($_SESSION['cart'][$id]);
            break;
        }
    }
    header("Location: cart.php");
    exit;
}

// Clear entire cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] ?? [] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart | Store Management</title>
<style>
    body { font-family:'Segoe UI', sans-serif; background:#f5f5f5; margin:0; padding:40px; }
    .container { max-width:800px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.05); }
    h2 { text-align:center; color:#6a1b9a; margin-bottom:30px; }

    table { width:100%; border-collapse: collapse; margin-bottom:20px; }
    th, td { padding:12px 10px; text-align:center; border-bottom:1px solid #eee; }
    th { background:#ba68c8; color:white; font-weight:500; }
    td { font-size:14px; }

    .btn { display:block; padding:10px 0; border:none; border-radius:20px; text-align:center; font-size:14px; text-decoration:none; color:white; transition:0.3s; width:100%; }
    .btn-buy { background:#43a047; }
    .btn-buy:hover { background:#388e3c; }
    .btn-remove { background:#e53935; }
    .btn-remove:hover { background:#c62828; }
    .btn-clear { background:#f57c00; }
    .btn-clear:hover { background:#ef6c00; }
    .btn-back { background:#ba68c8; }
    .btn-back:hover { background:#9c27b0; }

    .total { text-align:right; font-weight:bold; font-size:16px; margin:20px 0; }

    .cart-actions { display:flex; justify-content:space-between; margin-top:20px; gap:15px; }
    .cart-actions a { width:48%; }

    td .btn-cell { display:flex; flex-direction:column; gap:8px; }

    @media(max-width:600px){
        table, th, td { font-size:13px; }
        .cart-actions { flex-direction:column; }
        .cart-actions a { width:100%; }
    }
</style>
</head>
<body>

<div class="container">
    <h2>Your Cart</h2>

    <?php if (empty($cart)): ?>
        <p style="text-align:center;">Your cart is empty.</p>
        <div class="cart-actions">
            <a class="btn btn-back" href="user_dashboard.php">Continue Shopping</a>
        </div>
    <?php else: ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Price (Rs.)</th>
                <th>Quantity</th>
                <th>Subtotal (Rs.)</th>
                <th>Actions</th>
            </tr>
            <?php foreach($cart as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo number_format($item['price']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['price'] * $item['quantity']); ?></td>
                <td class="btn-cell">
                    <a class="btn btn-buy" href="buy.php?product=<?php echo urlencode($item['name']); ?>">Buy Now</a>
                    <a class="btn btn-remove" href="cart.php?remove=<?php echo urlencode($item['name']); ?>">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="total">
            Total: Rs. <?php echo number_format($total); ?>
        </div>

        <div class="cart-actions">
            <a class="btn btn-back" href="user_dashboard.php">Continue Shopping</a>
            <a class="btn btn-clear" href="cart.php?clear=true">Clear Cart</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
