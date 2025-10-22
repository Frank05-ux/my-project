<?php
session_start();

// ✅ Secure Access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "admin_db");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Handle Add Car
if (isset($_POST['add_car'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $status = trim($_POST['status']);

    if ($name !== "" && $price !== "") {
        $stmt = $conn->prepare("INSERT INTO car (name, price, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $price, $status);
        $stmt->execute();
        $stmt->close();
        header("Location: car.php?success=Car added successfully");
        exit();
    }
}

// ✅ Handle Delete Car
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM car WHERE id=$id");
    header("Location: car.php?success=Car deleted successfully");
    exit();
}

// ✅ Fetch Cars
$cars = $conn->query("SELECT * FROM car ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cars - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background: #f4f6f8;
        }

        .container {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #1e1f26;
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 15px 25px;
            color: #ccc;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #007bff;
            color: white;
        }

        /* Main */
        .main-content {
            margin-left: 240px;
            padding: 30px;
            width: calc(100% - 240px);
        }

        h1 {
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            text-align: left;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Buttons */
        .btn {
            padding: 8px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #0056b3;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #a71d2a;
        }

        /* Form Modal */
        .add-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        .add-form input, .add-form select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="car.php" class="active">🚗 Cars</a>
        <a href="inventories.php">📦 Inventories</a>
        <a href="customers.php">👥 Customers</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main -->
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Cars</h1>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <!-- Add Car Form -->
        <div class="add-form">
            <form method="POST">
                <h3>Add New Car</h3>
                <input type="text" name="name" placeholder="Car Name" required>
                <input type="text" name="price" placeholder="Price" required>
                <select name="status">
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                </select>
                <button type="submit" name="add_car" class="btn">Add Car</button>
            </form>
        </div>

        <!-- Cars Table -->
        <table>
            <tr>
                <th>ID</th>
                <th>Car Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if ($cars && $cars->num_rows > 0): ?>
                <?php while ($car = $cars->fetch_assoc()): ?>
                    <tr>
                        <td><?= $car['id'] ?></td>
                        <td><?= htmlspecialchars($car['name']) ?></td>
                        <td><?= htmlspecialchars($car['price']) ?></td>
                        <td><?= htmlspecialchars($car['status']) ?></td>
                        <td>
                            <a href="?delete=<?= $car['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this car?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No cars found</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
