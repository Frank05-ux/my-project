<?php
session_start();

// ✅ Redirect to login if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "admin_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Handle form submission
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $model = trim($_POST['model']);
    $price = floatval($_POST['price']);

    // ✅ Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = "images/cars/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $file_name; // Only store filename in DB
        }
    }

    // ✅ Insert into database (cars table)
    $stmt = $conn->prepare("INSERT INTO cars (name, model, price, image, status) VALUES (?, ?, ?, ?, 'Available')");
    $stmt->bind_param("ssds", $name, $model, $price, $image_path);
    $stmt->execute();
    $stmt->close();

    // ✅ Redirect to dashboard after success
    header("Location: dashboard.php?added=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Car</title>
<style>
body { 
    font-family: Arial, sans-serif;
    background: #1e1e2f;
    color: #fff;
    text-align: center;
    margin: 0;
    padding: 0;
}
form {
    background: #2e3440;
    padding: 30px;
    border-radius: 12px;
    margin: 50px auto;
    max-width: 500px;
}
input, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}
button {
    background: #00bfff;
    cursor: pointer;
    color: #fff;
    font-weight: bold;
}
a {
    color: #00bfff;
    display: inline-block;
    margin-top: 20px;
}
</style>
</head>
<body>
<h2>Add New Car</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Car Name" required>
    <input type="text" name="model" placeholder="Model" required>
    <input type="number" name="price" step="0.01" placeholder="Price" required>
    <input type="file" name="image" accept="image/*">
    <button type="submit" name="submit">Add Car</button>
</form>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
