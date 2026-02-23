<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Sample products
$products = [
    ["id"=>1, "name"=>"Dal", "image"=>"dal.jpg", "price"=>150],
    ["id"=>2, "name"=>"Dal (Moist)", "image"=>"dalmod.webp", "price"=>200],
    ["id"=>3, "name"=>"Dry Fruits", "image"=>"dryfruit.jpg", "price"=>450],
    ["id"=>4, "name"=>"Eggs (12 pcs)", "image"=>"egg.jpg", "price"=>300],
    ["id"=>5, "name"=>"Cooking Oil", "image"=>"oil.webp", "price"=>350],
    ["id"=>6, "name"=>"Rice", "image"=>"rice.webp", "price"=>500],
    ["id"=>7, "name"=>"Chips", "image"=>"chips.jpg", "price"=>120],
];

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    foreach ($products as $prod) {
        if ($prod['id'] == $productId) {
            $_SESSION['cart'][$productId] = [
                "name" => $prod['name'],
                "price" => $prod['price'],
                "quantity" => ($_SESSION['cart'][$productId]['quantity'] ?? 0) + 1
            ];
            break;
        }
    }
    header("Location: user_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | Store Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body { margin:0; font-family:'Segoe UI'; background: linear-gradient(135deg, #fceaff, #e0f7fa); }
    header { background:#ffffffcc; display:flex; justify-content: space-between; align-items:center; padding:15px 30px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    header h2 { color:#6a1b9a; margin:0; }
    header .nav-buttons button { margin-left:10px; padding:8px 15px; border:none; border-radius:20px; background:#ba68c8; color:white; cursor:pointer; transition:0.3s; }
    header .nav-buttons button:hover { background:#9c27b0; }
    .container { padding:40px 20px; }
    .products { display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:25px; }
    .product-card { background:#ffffffcc; border-radius:20px; padding:20px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.1); transition:0.3s; }
    .product-card:hover { transform: translateY(-8px); box-shadow:0 15px 35px rgba(186,104,200,0.3); }
    .product-card img { width:150px; height:150px; object-fit:cover; border-radius:15px; margin-bottom:15px; }
    .product-card h3 { color:#6a1b9a; margin-bottom:10px; }
    .product-card p { margin-bottom:15px; font-weight:bold; }
    .product-card button { padding:8px 15px; margin:5px; border:none; border-radius:20px; background:#ba68c8; color:white; cursor:pointer; transition:0.3s; }
    .product-card button:hover { background:#9c27b0; }
</style>
</head>
<body>

<header>
    <h2>Welcome, <?php echo $_SESSION['username'] ?? 'User'; ?>!</h2>
    <div class="nav-buttons">
        <button onclick="window.location.href='user_profile.php'">Manage Profile</button>
        <button onclick="window.location.href='cart.php'">Cart (<?php echo count($_SESSION['cart'] ?? []); ?>)</button>
        <button onclick="window.location.href='user_orders.php'">Your Orders</button>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
</header>

<div class="container">
    <h2 style="text-align:center; color:#6a1b9a;">Available Products</h2>
    <div class="products">
        <?php foreach($products as $prod): ?>
            <div class="product-card">
                <img src="img/<?php echo $prod['image']; ?>" alt="<?php echo $prod['name']; ?>">
                <h3><?php echo $prod['name']; ?></h3>
                <p>Rs. <?php echo number_format($prod['price']); ?></p>
                
                <!-- Add to Cart -->
                <form method="post" action="user_dashboard.php" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
                
                <!-- Buy Now -->
                <button onclick="window.location.href='buy.php?product=<?php echo urlencode($prod['name']); ?>'">Buy Now</button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
