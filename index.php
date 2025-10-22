<?php
session_start();

// ✅ Auto-redirect based on login session
if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_username'])) {
    header("Location: dashboard.php?page=dashboard");
    exit();
} elseif (isset($_SESSION['customer_id']) && isset($_SESSION['customer_name'])) {
    header("Location: user_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Car Sales System</title>
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}
body {
    height:100vh;
    background:url('https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    color:#fff;
}
body::before {
    content:"";
    position:absolute;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.65);
    z-index:0;
}
.container {
    position:relative;
    z-index:1;
    text-align:center;
    background:rgba(0,0,0,0.6);
    padding:40px 60px;
    border-radius:20px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
    max-width:400px;
}
h1 {
    font-size:28px;
    color:#f1c40f;
    margin-bottom:15px;
}
p {
    font-size:16px;
    margin-bottom:25px;
}
.buttons {
    display:flex;
    flex-direction:column;
    gap:15px;
}
a.button {
    display:block;
    padding:12px 0;
    border-radius:8px;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}
a.admin {
    background:#f1c40f;
    color:#000;
}
a.admin:hover {
    background:#d4ac0d;
}
a.user {
    background:#2ecc71;
    color:#fff;
}
a.user:hover {
    background:#27ae60;
}
footer {
    margin-top:30px;
    font-size:14px;
    color:#ccc;
}
@media(max-width:500px){
    .container {
        padding:30px;
        width:90%;
    }
    h1 { font-size:24px; }
}
</style>
</head>
<body>
<div class="container">
    <h1>Welcome to Melon Car Sales</h1>
    <p>Buy, Sell & Manage cars effortlessly.</p>
    <div class="buttons">
        <a href="login.php" class="button admin">🔐 Admin Login</a>
        <a href="user_login.php" class="button user">🚗 Customer Login</a>
    </div>
    <footer>© <?php echo date('Y'); ?> Melon Car Sales | All rights reserved.</footer>
</div>
</body>
</html>
