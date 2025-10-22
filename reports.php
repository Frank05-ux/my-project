<?php
session_start();
include 'db_connect.php';

// ✅ Secure Access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Fetch data safely
$totalCars = $conn->query("SELECT COUNT(*) AS total FROM car")->fetch_assoc()['total'] ?? 0;
$soldCars = $conn->query("SELECT COUNT(*) AS sold FROM car WHERE status='Sold'")->fetch_assoc()['sold'] ?? 0;
$availableCars = $conn->query("SELECT COUNT(*) AS available FROM car WHERE status='Available'")->fetch_assoc()['available'] ?? 0;
$totalCustomers = $conn->query("SELECT COUNT(*) AS total_customers FROM customers")->fetch_assoc()['total_customers'] ?? 0;
$totalSales = $conn->query("SELECT IFNULL(SUM(amount),0) AS total_sales FROM sales")->fetch_assoc()['total_sales'] ?? 0;
$uniqueCarsSold = $conn->query("SELECT COUNT(DISTINCT car_id) AS unique_sold FROM sales")->fetch_assoc()['unique_sold'] ?? 0;

// ✅ Prepare data for export
$data = [];
$result = $conn->query("SELECT id, car_id, customer_id, amount, sale_date FROM sales ORDER BY sale_date DESC");
$data[] = ["ID", "Car ID", "Customer ID", "Amount", "Date"];
while ($row = $result->fetch_assoc()) {
    $data[] = array_values($row);
}

// ✅ Export Functions
function exportExcel($data, $filename) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=$filename");
    foreach ($data as $row) echo implode("\t", $row) . "\n";
}
function exportPDF($data, $filename) {
    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=$filename");
    echo "Melon Car Sales Report\n\n";
    foreach ($data as $row) echo implode(" | ", $row) . "\n";
}

// ✅ Handle export requests
if (isset($_POST['export_excel'])) { exportExcel($data, "sales_report.xls"); exit(); }
if (isset($_POST['export_pdf'])) { exportPDF($data, "sales_report.pdf"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reports | Melon Car Sales</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* 🌈 RESET */
* {
  margin: 0; padding: 0; box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

/* 🏙️ Background */
body {
  display: flex;
  min-height: 100vh;
  background: url('https://images.unsplash.com/photo-1592194996308-7b43878e84a6?auto=format&fit=crop&w=1950&q=80') center/cover no-repeat fixed;
  color: #fff;
}
body::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.6);
  backdrop-filter: blur(4px);
  z-index: -1;
}

/* 🧭 Sidebar */
.sidebar {
  width: 250px;
  background: rgba(0,0,0,0.8);
  border-right: 1px solid rgba(0,255,204,0.2);
  display: flex;
  flex-direction: column;
  padding: 30px;
  position: fixed;
  top: 0; left: 0; bottom: 0;
  box-shadow: 2px 0 10px rgba(0,255,204,0.1);
}
.sidebar h2 {
  text-align: center;
  color: #00ffcc;
  text-shadow: 0 0 15px #00ffcc;
  margin-bottom: 35px;
}
.sidebar a {
  color: #ccc;
  text-decoration: none;
  padding: 12px 18px;
  margin-bottom: 12px;
  border-radius: 8px;
  font-weight: 500;
  transition: 0.3s;
}
.sidebar a:hover, .sidebar a.active {
  background: rgba(0,255,204,0.15);
  color: #00ffcc;
  box-shadow: 0 0 10px rgba(0,255,204,0.3);
}
.logout {
  background: #ff4444;
  text-align: center;
  padding: 12px;
  border-radius: 8px;
  margin-top: auto;
  font-weight: bold;
  color: white;
  transition: 0.3s;
}
.logout:hover {
  background: #ff1f1f;
  box-shadow: 0 0 10px #ff1f1f;
}

/* 🧩 Content */
.content {
  flex: 1;
  margin-left: 250px;
  padding: 40px;
  background: rgba(255,255,255,0.07);
  backdrop-filter: blur(8px);
  border-left: 1px solid rgba(255,255,255,0.1);
  overflow-y: auto;
}
header {
  text-align: center;
  margin-bottom: 40px;
}
header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #00ffcc;
  text-shadow: 0 0 10px rgba(0,255,204,0.5);
}

/* 💠 Statistic Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 25px;
  margin-bottom: 40px;
}
.card {
  background: rgba(0,0,0,0.5);
  border: 1px solid rgba(0,255,204,0.2);
  border-radius: 15px;
  padding: 25px 15px;
  text-align: center;
  box-shadow: 0 0 20px rgba(0,255,204,0.1);
  transition: all 0.3s ease;
  animation: fadeIn 0.8s ease;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 0 25px rgba(0,255,204,0.4);
}
.card h2 {
  font-size: 2rem;
  color: #00ffcc;
  margin-bottom: 8px;
  text-shadow: 0 0 10px rgba(0,255,204,0.6);
}
.card p {
  font-size: 0.95rem;
  letter-spacing: 1px;
  color: #ccc;
  text-transform: uppercase;
}

/* 📦 Export Buttons */
.export-buttons {
  text-align: center;
  margin-bottom: 30px;
}
.export-buttons button {
  padding: 12px 25px;
  margin: 10px;
  font-size: 16px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, #00ffcc, #00997f);
  color: #000;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}
.export-buttons button:hover {
  transform: scale(1.05);
  background: linear-gradient(135deg, #00ccaa, #006666);
  color: #fff;
}

/* ⬅ Back Button */
.back-btn {
  display: inline-block;
  margin-top: 15px;
  padding: 12px 25px;
  border-radius: 10px;
  background: linear-gradient(135deg, #00ffcc, #00bfa5);
  color: #000;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.back-btn:hover {
  transform: scale(1.05);
  background: linear-gradient(135deg, #00ccaa, #008080);
  color: #fff;
}

/* 👣 Footer */
footer {
  text-align: center;
  margin-top: 40px;
  color: #aaa;
  font-size: 0.9rem;
}

/* ✨ Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* 📱 Responsive */
@media(max-width: 768px) {
  body { flex-direction: column; }
  .sidebar {
    width: 100%;
    flex-direction: row;
    overflow-x: auto;
    position: relative;
    justify-content: space-around;
  }
  .sidebar a { flex: 1; text-align: center; margin: 0 5px; }
  .content { margin-left: 0; padding: 20px; }
}
</style>
</head>
<body>

<!-- 🧭 Sidebar -->
<div class="sidebar">
  <h2>Melon Sales</h2>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="inventory.php">🚗 Inventories</a>
  <a href="customers.php">👥 Customers</a>
  <a href="sales.php">💰 Sales</a>
  <a href="reports.php" class="active">📊 Reports</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- 📊 Content -->
<div class="content">
  <header><h1>📈 System Performance Reports</h1></header>

  <div class="cards">
    <div class="card"><h2><?= $totalCars ?></h2><p>Total Cars</p></div>
    <div class="card"><h2><?= $soldCars ?></h2><p>Sold Cars</p></div>
    <div class="card"><h2><?= $availableCars ?></h2><p>Available Cars</p></div>
    <div class="card"><h2>KSh <?= number_format($totalSales, 2) ?></h2><p>Total Sales</p></div>
    <div class="card"><h2><?= $uniqueCarsSold ?></h2><p>Unique Cars Sold</p></div>
    <div class="card"><h2><?= $totalCustomers ?></h2><p>Total Customers</p></div>
  </div>

  <div class="export-buttons">
    <form method="POST">
      <button name="export_excel" type="submit">💾 Export to Excel</button>
      <button name="export_pdf" type="submit">📄 Export to PDF</button>
    </form>
  </div>

  <center><a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a></center>

  <footer>© <?= date('Y') ?> Melon Car Sales Management System | Designed with 💚 by Melon</footer>
</div>

</body>
</html>
<?php $conn->close(); ?>
