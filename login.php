<?php
session_start();
include 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Please enter username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Frank Car Sales</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column; /* allows for header/sidebar + content */
    justify-content: center;
    align-items: center;
    color: #fff;

    /* 🌆 Background setup */
    background: url('images/cars/audi_a4.jpeg') center center / cover no-repeat fixed;
    position: relative;
    overflow-x: hidden;
}

/* 🖤 Dark overlay for contrast */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    z-index: -1; /* ensures overlay is behind all content */
}

/* ✨ Optional: Add smooth fade effect */
body {
    animation: fadeIn 1.2s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.login-card{
    position:relative;z-index:1;
    background:rgba(0,0,0,0.85);
    padding:40px 30px;
    border-radius:10px;
    width:350px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.5);
}
.login-card h2{
    margin-bottom:20px;
    color:#f1c40f;
}
.login-card input[type="text"],
.login-card input[type="password"]{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:5px;
    border:none;
    outline:none;
}
.login-card button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background:#f1c40f;
    border:none;
    border-radius:5px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    color:#000;
    transition:0.3s;
}
.login-card button:hover{background:#d4ac0d;}
.error{color:#e74c3c;font-weight:bold;margin:10px 0;}
@media(max-width:400px){
    .login-card{width:90%;padding:30px 20px;}
}
</style>
</head>
<body>
<div class="login-card">
    <h2>Admin Login</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
