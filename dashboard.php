<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "admin_db");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$conn->query("
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    car_id INT NOT NULL,
    inventory_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES car(id) ON DELETE CASCADE
)");

function getCount($conn, $q) {
  $r = $conn->query($q);
  return $r ? $r->fetch_assoc()['total'] : 0;
}

$totalCars = getCount($conn, "SELECT COUNT(*) AS total FROM car");
$soldCars = getCount($conn, "SELECT COUNT(*) AS total FROM car WHERE status='sold'");
$totalCustomers = getCount($conn, "SELECT COUNT(*) AS total FROM customers");
$totalInventory = getCount($conn, "SELECT COUNT(*) AS total FROM inventory");

$carColumn = "name";
$colCheck = $conn->query("SHOW COLUMNS FROM car LIKE 'car_name'");
if ($colCheck && $colCheck->num_rows > 0) $carColumn = "car_name";
else {
  $colCheck = $conn->query("SHOW COLUMNS FROM car LIKE 'model'");
  if ($colCheck && $colCheck->num_rows > 0) $carColumn = "model";
}

$q = "
SELECT i.id, c.full_name AS customer, car.$carColumn AS car_name,
       i.inventory_date, i.status
FROM inventory i
JOIN customers c ON i.customer_id = c.id
JOIN car ON i.car_id = car.id
ORDER BY i.inventory_date DESC
LIMIT 5";
$inventory = $conn->query($q);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Car Inventory</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== GLOBAL ===== */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body {
  background: url('images/cars/VW_golf.jpeg') no-repeat center center fixed;
  background-size: cover;
  min-height:100vh;
  display:flex;
  color:#e5e7eb;
  position:relative;
  overflow-x:hidden;
}
body::before {
  content:'';
  position:absolute;
  top:0;left:0;right:0;bottom:0;
  background:rgba(0,0,0,0.55);
  backdrop-filter:blur(3px);
  z-index:-1;
}

/* ===== SIDEBAR ===== */
.sidebar {
  width:260px;
  background:rgba(17,24,39,0.95);
  color:#f9fafb;
  height:100vh;
  position:fixed;
  top:0;left:0;
  display:flex;
  flex-direction:column;
  transition:0.3s;
  box-shadow:3px 0 15px rgba(0,0,0,0.4);
}
.sidebar-header {
  text-align:center;
  padding:25px 10px;
  border-bottom:1px solid rgba(255,255,255,0.1);
}
.sidebar-header img {
  width:70px;border-radius:50%;border:3px solid #3b82f6;margin-bottom:10px;
}
.sidebar h2 {font-size:22px;color:#60a5fa;font-weight:600;}
.nav-links {list-style:none;margin-top:25px;flex:1;}
.nav-links a {
  display:flex;align-items:center;
  color:#cbd5e1;text-decoration:none;
  padding:14px 25px;
  transition:0.3s;font-weight:500;
  border-radius:10px;
  margin:5px 12px;
}
.nav-links a i {margin-right:12px;width:22px;text-align:center;}
.nav-links a:hover, .nav-links a.active {
  background:linear-gradient(90deg,#3b82f6,#06b6d4);
  color:#fff;
  box-shadow:0 3px 10px rgba(59,130,246,0.5);
}
.logout {
  text-align:center;
  padding:16px;
  background:#ef4444;
  color:white;
  text-decoration:none;
  font-weight:600;
  transition:0.3s;
}
.logout:hover {background:#dc2626;}

/* ===== TOP BAR ===== */
.top-navbar {
  position:fixed;
  left:260px;right:0;top:0;
  height:70px;
  background:rgba(255,255,255,0.1);
  backdrop-filter:blur(8px);
  border-bottom:1px solid rgba(255,255,255,0.1);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 30px;color:#f9fafb;z-index:100;
}
.top-navbar h3 {font-size:20px;font-weight:600;}
.top-navbar .welcome {font-size:16px;opacity:0.9;}

/* ===== MAIN ===== */
.main {
  margin-left:260px;
  padding:100px 40px 40px;
  flex:1;
}
.main-content {
  background:rgba(255,255,255,0.1);
  backdrop-filter:blur(12px);
  border-radius:20px;
  padding:35px;
  box-shadow:0 8px 25px rgba(0,0,0,0.3);
  animation:fadeIn 0.6s ease;
}
h1 {font-size:28px;color:#fff;margin-bottom:10px;}
p {color:#cbd5e1;margin-bottom:25px;font-size:15px;}
@keyframes fadeIn {from{opacity:0;transform:translateY(15px);}to{opacity:1;transform:translateY(0);}}

/* ===== CARDS ===== */
.stats {display:flex;gap:20px;flex-wrap:wrap;margin-bottom:30px;}
.card {
  flex:1;min-width:230px;
  background:rgba(30,41,59,0.8);
  border-radius:18px;
  text-align:center;
  padding:25px;
  box-shadow:0 6px 20px rgba(0,0,0,0.3);
  transition:.3s;
  position:relative;
  overflow:hidden;
}
.card::before {
  content:'';
  position:absolute;
  top:0;left:-100%;
  width:100%;height:100%;
  background:linear-gradient(120deg,rgba(255,255,255,0.2),transparent);
  transition:0.6s;
}
.card:hover::before {left:100%;}
.card:hover {transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,0.4);}
.card i {font-size:36px;color:#3b82f6;margin-bottom:10px;}
.card h3 {color:#93c5fd;margin-bottom:8px;font-size:17px;}
.card p {font-size:22px;font-weight:bold;color:#fff;}

/* ===== TABLE ===== */
table {
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
  border-radius:12px;
  overflow:hidden;
  background:rgba(17,24,39,0.8);
  color:#e5e7eb;
}
th,td {
  padding:14px 18px;
  border-bottom:1px solid rgba(255,255,255,0.1);
  text-align:left;
  font-size:14px;
}
th {background:rgba(37,99,235,0.9);}
tr:hover {background:rgba(59,130,246,0.2);transition:.3s;}

@media(max-width:900px){
  .sidebar{width:220px;}
  .main{margin-left:220px;padding:80px 20px;}
  .top-navbar{left:220px;}
}
@media(max-width:600px){
  .sidebar{position:fixed;left:-100%;z-index:999;width:220px;}
  .main{margin-left:0;padding:100px 15px;}
  .sidebar.active{left:0;}
  .toggle-btn{
    display:block;position:fixed;top:15px;left:15px;
    background:#3b82f6;color:#fff;padding:10px 15px;
    border-radius:5px;cursor:pointer;z-index:1000;
  }
}
</style>
</head>
<body>

<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <img src="https://cdn-icons-png.flaticon.com/512/743/743007.png" alt="Admin">
    <h2>🚗 Admin Panel</h2>
  </div>
  <ul class="nav-links">
    <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="car.php"><i class="fas fa-car"></i> Cars</a></li>
    <li><a href="customers.php"><i class="fas fa-users"></i> Customers</a></li>
    <li><a href="inventory.php"><i class="fas fa-warehouse"></i> Inventory</a></li>
  </ul>
  <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('active')">
  <i class="fas fa-bars"></i>
</div>

<div class="top-navbar">
  <h3>Car Inventory Dashboard</h3>
  <div class="welcome">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
</div>

<div class="main">
  <div class="main-content">
    <h1>Dashboard Overview</h1>
    <p>Here’s a summary of your car inventory and customer activity.</p>

    <div class="stats">
      <div class="card"><i class="fas fa-car"></i><h3>Total Cars</h3><p><?= $totalCars ?></p></div>
      <div class="card"><i class="fas fa-check-circle"></i><h3>Sold Cars</h3><p><?= $soldCars ?></p></div>
      <div class="card"><i class="fas fa-users"></i><h3>Customers</h3><p><?= $totalCustomers ?></p></div>
      <div class="card"><i class="fas fa-warehouse"></i><h3>Inventory</h3><p><?= $totalInventory ?></p></div>
    </div>

    <h2 style="margin-top:40px;color:#93c5fd;">Recent Inventory</h2>
    <table>
      <tr><th>ID</th><th>Customer</th><th>Car</th><th>Date</th><th>Status</th></tr>
      <?php if($inventory && $inventory->num_rows > 0): ?>
        <?php while($i = $inventory->fetch_assoc()): ?>
          <tr>
            <td><?= $i['id'] ?></td>
            <td><?= htmlspecialchars($i['customer']) ?></td>
            <td><?= htmlspecialchars($i['car_name']) ?></td>
            <td><?= $i['inventory_date'] ?></td>
            <td><?= ucfirst($i['status']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No inventory records found</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
</body>
</html>
