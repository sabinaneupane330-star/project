<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* GLOBAL STYLES */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fceaff, #e0f7fa);
            color: #333;
        }

        a { text-decoration: none; }

        /* HEADER */
        header {
            text-align: center;
            padding: 50px 20px;
        }

        .logo {
            width: 150px;
            margin-bottom: 20px;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { filter: drop-shadow(0 0 10px rgba(255,105,180,0.6)); }
            to { filter: drop-shadow(0 0 30px rgba(138,43,226,0.9)); }
        }

        h1 {
            font-size: 38px;
            margin: 10px 0;
        }

        .welcome {
            font-size: 22px;
            color: #6a1b9a;
            margin-top: 10px;
            animation: slideDown 1.5s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slogan {
            font-size: 18px;
            color: #555;
            margin-bottom: 25px;
        }

        .buttons {
            margin-top: 20px;
        }

        .btn {
            padding: 12px 28px;
            margin: 6px;
            border: none;
            border-radius: 30px;
            background: #ba68c8;
            color: white;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #9c27b0;
            transform: scale(1.05);
        }

        /* FEATURES SECTION */
        .container {
            padding: 50px 20px;
        }

        .section-title {
            text-align: center;
            font-size: 30px;
            color: #6a1b9a;
            margin-bottom: 40px;
        }

        .cards-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: #ffffffcc;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            text-align: center;
            animation: fadeUp 1s ease;
            transition: all 0.3s;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(186,104,200,0.45);
        }

        .card h3 {
            color: #6a1b9a;
            margin-bottom: 10px;
        }

        footer {
            background: #ffffffaa;
            padding: 25px;
            text-align: center;
        }

        .support {
            font-size: 14px;
            color: #444;
        }

        .support a {
            color: #6a1b9a;
            font-weight: bold;
        }

    </style>
</head>

<body>

<header>
    <img src="img/logo.png" alt="Logo" class="logo">

    <h1>Store Management System</h1>

    <div class="welcome">✨ Welcome to Your Smart Store ✨</div>

    <p class="slogan">Smart Inventory • Seamless Sales • Simple Management</p>

    <div class="buttons">
        <a href="login.php"><button class="btn">Login</button></a>
        <a href="register.php"><button class="btn">Register</button></a>
    </div>
</header>

<!-- FEATURES SECTION -->
<div class="container">
    <h2 class="section-title">Why Choose Our System?</h2>

    <div class="cards-wrapper">
        <div class="card">
            <h3>🛒 Product Catalog</h3>
            <p>Browse and manage products with images, pricing, and updates.</p>
        </div>

        <div class="card">
            <h3>🧾 Cart & Checkout</h3>
            <p>Smooth cart experience with checkout and order placement.</p>
        </div>

        <div class="card">
            <h3>📦 Order Tracking</h3>
            <p>Track your orders and order history.</p>
        </div>

        <div class="card">
            <h3>⚡ Fast & Responsive</h3>
            <p>Optimized performance with responsive design for all devices.</p>
        </div>

    </div>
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
