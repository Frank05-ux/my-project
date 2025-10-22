<?php
session_start();

// ✅ Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "admin_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Handle Add Sale
$message = "";
if (isset($_POST['record_sale'])) {
    $car_id = $_POST['car_id'];
    $customer_id = $_POST['customer_id'];
    $amount = $_POST['amount'];
    $sale_date = date('Y-m-d');

    if (!empty($car_id) && !empty($customer_id) && !empty($amount)) {
        $stmt = $conn->prepare("INSERT INTO sales (car_id, customer_id, amount, sale_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $car_id, $customer_id, $amount, $sale_date);
        if ($stmt->execute()) {
            $conn->query("UPDATE car SET status='Sold' WHERE id=$car_id");
            $message = "✅ Sale recorded successfully!";
        } else {
            $message = "❌ Failed to record sale. Try again.";
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please fill all fields.";
    }
}

// ✅ Fetch dropdown data
$cars = $conn->query("SELECT id, name FROM car WHERE status='Available'");
$customers = $conn->query("SELECT id, full_name FROM customers");

// ✅ Fetch sales data
$sql = "
SELECT 
    s.id,
    car.name AS car_name,
    car.model AS car_model,
    car.price AS car_price,
    cu.full_name AS customer_name,
    s.amount,
    s.sale_date
FROM sales s
LEFT JOIN car ON s.car_id = car.id
LEFT JOIN customers cu ON s.customer_id = cu.id
ORDER BY s.id DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>💰 Sales | Melon Car Sales</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* 🌈 Reset and Base */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
  display:flex;min-height:100vh;background:#eef2f3;color:#333;
}

/* 🌿 Sidebar */
.sidebar{
  width:260px;background:linear-gradient(180deg,#007f80,#00ccaa);
  display:flex;flex-direction:column;padding:20px;
  position:fixed;top:0;left:0;bottom:0;color:white;
  box-shadow:3px 0 10px rgba(0,0,0,0.2);z-index:2;
}
.sidebar h2{text-align:center;margin-bottom:30px;font-weight:700;font-size:1.5rem;}
.sidebar a{
  color:white;text-decoration:none;padding:12px 15px;
  margin-bottom:10px;border-radius:8px;transition:0.3s;
  font-weight:500;display:flex;align-items:center;gap:8px;
}
.sidebar a:hover,.sidebar a.active{
  background:rgba(255,255,255,0.2);
  transform:translateX(5px);
}
.logout{
  background:#ff6666;text-align:center;padding:10px 0;
  border-radius:8px;margin-top:auto;font-weight:bold;
  transition:0.3s;
}
.logout:hover{background:#e63e3e;}

/* 🧾 Main Content */
.content{
  flex:1;padding:40px;margin-left:260px;
  background:#f9fafa;animation:fadeIn 0.5s ease-in;
}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}

/* ✨ Header */
header{text-align:center;margin-bottom:25px;}
header h1{
  color:#007f80;
  font-size:2rem;
  font-weight:700;
  letter-spacing:1px;
}

/* ✅ Message Styling */
.success, .error{
  text-align:center;padding:12px 18px;border-radius:8px;
  margin-bottom:20px;font-weight:600;width:80%;margin:auto;
}
.success{background:#d4edda;color:#155724;box-shadow:0 2px 5px rgba(0,128,0,0.2);}
.error{background:#f8d7da;color:#721c24;box-shadow:0 2px 5px rgba(255,0,0,0.2);}

/* 🧩 Form Styling */
form{
  background:#fff;padding:25px;border-radius:10px;
  margin-bottom:30px;display:flex;flex-wrap:wrap;
  gap:15px;justify-content:center;align-items:center;
  box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
form select, form input{
  padding:12px;width:220px;border:1px solid #ccc;border-radius:6px;
  font-size:15px;outline:none;transition:0.3s;
}
form select:focus, form input:focus{border-color:#00bfa5;}
form button{
  padding:12px 25px;background:#00bfa5;color:white;border:none;
  border-radius:8px;font-size:16px;cursor:pointer;
  font-weight:600;transition:0.3s;
}
form button:hover{background:#009e88;transform:translateY(-2px);}

/* 📋 Table */
.table-container{
  overflow-x:auto;background:#fff;
  padding:20px;border-radius:12px;
  box-shadow:0 2px 12px rgba(0,0,0,0.1);
}
table{
  width:100%;border-collapse:collapse;margin-top:10px;
}
th, td{
  padding:14px;text-align:center;border-bottom:1px solid #eaeaea;
}
th{
  background:#00bfa5;color:white;font-size:0.9rem;
  letter-spacing:0.5px;text-transform:uppercase;
}
tbody tr:nth-child(even){background:#f6fffd;}
tbody tr:hover{background:#eafff9;transition:0.3s;}
td{color:#444;font-size:0.95rem;}

/* 📱 Responsive */
@media(max-width:768px){
  body{flex-direction:column;}
  .sidebar{
    width:100%;flex-direction:row;overflow-x:auto;
    position:relative;justify-content:center;
  }
  .sidebar a{flex:1;text-align:center;margin:0 5px;}
  .content{margin-left:0;padding:20px;}
  form select, form input{width:100%;}
}

/* 🔻 Footer */
footer{
  text-align:center;margin-top:30px;color:#777;
  font-size:0.9rem;letter-spacing:0.5px;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>🚘 Melon Motors</h2>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="inventory.php">🚗 Inventory</a>
  <a href="customers.php">👥 Customers</a>
  <a href="sales.php" class="active">💰 Sales</a>
  <a href="reports.php">📊 Reports</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- Content -->
<div class="content">
  <header><h1>💰 Sales Management</h1></header>

  <?php if ($message): ?>
    <div class="<?= str_contains($message, '✅') ? 'success' : 'error' ?>">
      <?= htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <!-- Add Sale Form -->
  <form method="POST">
    <select name="car_id" required>
      <option value="">-- Select Car --</option>
      <?php while ($c = $cars->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <select name="customer_id" required>
      <option value="">-- Select Customer --</option>
      <?php while ($cu = $customers->fetch_assoc()): ?>
        <option value="<?= $cu['id'] ?>"><?= htmlspecialchars($cu['full_name']) ?></option>
      <?php endwhile; ?>
    </select>

    <input type="number" name="amount" placeholder="Amount (KSh)" required>

    <button type="submit" name="record_sale">💾 Record Sale</button>
  </form>

  <!-- Sales Table -->
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Car Name</th>
          <th>Model</th>
          <th>Price (KSh)</th>
          <th>Customer</th>
          <th>Amount Paid (KSh)</th>
          <th>Sale Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']); ?></td>
            <td><?= htmlspecialchars($row['car_name'] ?? 'Unknown'); ?></td>
            <td><?= htmlspecialchars($row['car_model'] ?? '-'); ?></td>
            <td><?= number_format($row['car_price'] ?? 0); ?></td>
            <td><?= htmlspecialchars($row['customer_name'] ?? 'Unknown'); ?></td>
            <td><?= number_format($row['amount'] ?? 0); ?></td>
            <td><?= htmlspecialchars($row['sale_date']); ?></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">🚫 No sales recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <footer>© <?= date('Y'); ?> Melon Car Sales Management System</footer>
</div>

</body>
</html>

<?php $conn->close(); ?>
