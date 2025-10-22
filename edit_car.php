<?php
session_start();

// ✅ Show errors during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Connect to database
$conn = new mysqli("localhost", "root", "", "admin_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Validate car ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2 style='color:red;text-align:center;'>Invalid Car ID.</h2>";
    exit();
}

$id = intval($_GET['id']);

// ✅ Fetch car details
$stmt = $conn->prepare("SELECT id, name, model, price, status, image FROM car WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<h2 style='color:red;text-align:center;'>Car not found.</h2>";
    exit();
}

$car = $result->fetch_assoc();
$stmt->close();

// ✅ Handle form submission
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $model = trim($_POST['model']);
    $price = floatval($_POST['price']);
    $status = $_POST['status'];
    $image_path = $car['image']; // keep old image

    // ✅ Handle new image upload
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Delete old image
            if (!empty($car['image']) && file_exists($car['image'])) {
                unlink($car['image']);
            }
            $image_path = $target_file;
        }
    }

    // ✅ Update car info
    $update = $conn->prepare("UPDATE car SET name=?, model=?, price=?, status=?, image=? WHERE id=?");
    $update->bind_param("ssdssi", $name, $model, $price, $status, $image_path, $id);

    if ($update->execute()) {
        $update->close();
        $conn->close();
        // ✅ Redirect to inventory with success message
        header("Location: inventory.php?update=success");
        exit();
    } else {
        echo "<p style='color:red;text-align:center;'>Error updating car: " . $conn->error . "</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Car</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #0f172a;
    color: #fff;
    text-align: center;
    margin: 0;
    padding: 0;
}
.container {
    background: #1e293b;
    padding: 30px;
    border-radius: 12px;
    max-width: 500px;
    margin: 60px auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
}
h2 {
    color: #00bfff;
}
input, select, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    font-size: 16px;
}
input, select {
    background: #334155;
    color: #fff;
}
button {
    background: #00bfff;
    color: #fff;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #0284c7;
}
img {
    max-width: 180px;
    margin: 10px 0;
    border-radius: 8px;
}
a.back {
    display: inline-block;
    margin-top: 15px;
    color: #00bfff;
    text-decoration: none;
}
a.back:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Edit Car Details</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" value="<?= htmlspecialchars($car['name']) ?>" placeholder="Car Name" required>
        <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" placeholder="Model">
        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($car['price']) ?>" placeholder="Price" required>
        <select name="status" required>
            <option value="Available" <?= $car['status']=='Available'?'selected':'' ?>>Available</option>
            <option value="Sold" <?= $car['status']=='Sold'?'selected':'' ?>>Sold</option>
        </select>

        <?php if (!empty($car['image'])): ?>
            <img src="<?= htmlspecialchars($car['image']) ?>" alt="Car Image">
        <?php endif; ?>

        <input type="file" name="image" accept="image/*">
        <button type="submit" name="submit">Update Car</button>
    </form>

    <a href="inventory.php" class="back">⬅ Back to Inventory</a>
</div>
</body>
</html>
