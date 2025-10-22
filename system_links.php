<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Car Sales System Links</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body {
    background: url('images/cars/dashboard_bg.jpeg') center/cover no-repeat fixed;
    color: #fff;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.container {
    max-width: 500px;
    width: 90%;
    padding: 30px;
    background: rgba(0,0,0,0.85);
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 0 25px rgba(0,0,0,0.7);
}
h1 {
    margin-bottom: 30px;
    font-size: 28px;
    color: #f1c40f;
    letter-spacing: 1px;
}
a.link-btn {
    display: block;
    margin: 10px 0;
    padding: 12px 20px;
    background: #00ffcc;
    color: #000;
    text-decoration: none;
    border-radius: 8px;
    font-size: 18px;
    font-weight: bold;
    transition: 0.3s;
}
a.link-btn:hover {
    background: #00d4a5;
    transform: scale(1.05);
}
hr {
    border: 1px solid #555;
    margin: 20px 0;
}
@media(max-width:480px){
    h1 { font-size:24px; }
    a.link-btn { font-size:16px; padding:10px 15px; }
}
</style>
</head>
<body>
<div class="container">
    <h1>🚗 Car Sales System Links</h1>

    <!-- User Section -->
    <a class="link-btn" href="user_login.php">🔑 User Login</a>
    <a class="link-btn" href="user_dashboard.php">🏠 User Dashboard</a>
    <a class="link-btn" href="logout.php">🚪 Logout</a>

    <hr>

    <!-- Admin Section -->
    <a class="link-btn" href="login.php">🛠 Admin Login</a>
    <a class="link-btn" href="dashboard.php">📊 Admin Dashboard</a>
    <a class="link-btn" href="customers.php">✉ Customer Messages</a>
    <a class="link-btn" href="sales.php">💰 Sales Report</a>
    <a class="link-btn" href="index.php">🏠 Index Dashboard</a>
</div>
</body>
</html>
