<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logged Out</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: url('https://images.unsplash.com/photo-1618005198919-2e5862a36be1?auto=format&fit=crop&w=1950&q=80') center/cover no-repeat fixed;
    color: #fff;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    text-align: center;
}
.container {
    background: rgba(0,0,0,0.7);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.8);
    opacity: 0;
    transform: scale(0.9);
    transition: all 0.3s ease;
}
.container.show {
    opacity: 1;
    transform: scale(1);
}
h1 { font-size: 36px; margin-bottom: 20px; }
p { font-size: 20px; margin-bottom: 30px; }
</style>
<script>
// Show the container with a small animation
window.onload = function() {
    document.querySelector('.container').classList.add('show');

    // Redirect after 0.5 seconds
    setTimeout(function() {
        window.location.href = "login.php";
    }, 500);
};
</script>
</head>
<body>
<div class="container">
    <h1>👋 You have successfully logged out!</h1>
    <p>Redirecting to login page...</p>
</div>
</body>
</html>
