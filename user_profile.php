<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "store_management");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current user info
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $state = trim($_POST['state']);
    $password = trim($_POST['password']);

    // Prepare update query
    if (!empty($password)) {
        $password_hash = hash('sha256', $password);
        $update_sql = "UPDATE users SET full_name=?, email=?, phone=?, address=?, state=?, password=? WHERE user_id=?";
        $stmt = $conn->prepare($update_sql);
        if (!$stmt) die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        $stmt->bind_param("ssssssi", $full_name, $email, $phone, $address, $state, $password_hash, $user_id);
    } else {
        $update_sql = "UPDATE users SET full_name=?, email=?, phone=?, address=?, state=? WHERE user_id=?";
        $stmt = $conn->prepare($update_sql);
        if (!$stmt) die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        $stmt->bind_param("sssssi", $full_name, $email, $phone, $address, $state, $user_id);
    }

    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
        $_SESSION['username'] = $full_name;
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $message = "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile | Store Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background: #f9f9f9;
}
.container {
    max-width: 500px;
    margin: 80px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}
h2 {
    text-align:center;
    color:#6a1b9a;
    margin-bottom:25px;
}
.message {
    text-align:center;
    color:green;
    font-weight:bold;
    margin-bottom:15px;
}
form { display:flex; flex-direction:column; }
label { margin-top:15px; font-weight:bold; }
input, textarea { padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc; width:100%; }
button { margin-top:25px; padding:12px; background:#6a1b9a; color:#fff; border:none; border-radius:25px; cursor:pointer; font-size:16px; transition:0.3s; }
button:hover { background:#4b0f75; }
.logout-btn {
    background:#e53935;
    margin-top:15px;
}
.logout-btn:hover { background:#b71c1c; }
.dashboard-btn {
    background:#0288d1;
    margin-top:10px;
}
.dashboard-btn:hover { background:#01579b; }
</style>
</head>
<body>

<div class="container">
    <h2>Update Your Profile</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

        <label>Address</label>
        <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>

        <label>State</label>
        <input type="text" name="state" value="<?php echo htmlspecialchars($user['state']); ?>">

        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password">

        <button type="submit">Update Profile</button>
    </form>

    <form action="logout.php" method="POST">
        <button type="submit" class="logout-btn">Logout</button>
    </form>

    <form action="user_dashboard.php" method="GET">
        <button type="submit" class="dashboard-btn">Back to Dashboard</button>
    </form>
</div>

</body>
</html>
