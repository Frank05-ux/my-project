<?php
session_start();
include 'db_connect.php';

// ✅ Check admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// ✅ Handle Add Customer
if (isset($_POST['add_customer'])) {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Customer added successfully!'); window.location='customers.php';</script>";
    exit();
}

// ✅ Handle Send Message
if (isset($_POST['send_message'])) {
    $customer_id = $_POST['customer_id'];
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['msg']);

    $stmt = $conn->prepare("INSERT INTO messages (customer_id, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $customer_id, $subject, $msg);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('📨 Message sent successfully!'); window.location='customers.php';</script>";
    exit();
}

// ✅ Fetch customers
$customers = $conn->query("SELECT * FROM customers ORDER BY id DESC");
$customerList = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Management | Melon System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
  display:flex;
  min-height:100vh;
  background:#f8f9fa;
  color:#333;
}
.sidebar{
  width:250px;
  background:#ffffff;
  border-right:1px solid #ddd;
  display:flex;
  flex-direction:column;
  padding:20px;
}
.sidebar h2{text-align:center;color:#007bff;margin-bottom:25px;}
.sidebar a{
  color:#333;text-decoration:none;padding:12px 15px;
  margin-bottom:10px;border-radius:6px;transition:0.3s;font-weight:500;
}
.sidebar a:hover,.sidebar a.active{
  background:#007bff;color:#fff;
}
.logout{
  background:#dc3545;text-align:center;padding:10px 0;border-radius:6px;margin-top:auto;color:#fff;
}
.logout:hover{background:#c82333;}
.content{
  flex:1;padding:25px;overflow-y:auto;
}
header{
  display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;
}
header h1{color:#007bff;}
h2{color:#007bff;margin-bottom:15px;}

/* ✅ Form Styling */
form{
  display:grid;gap:15px;background:#ffffff;
  padding:25px;border-radius:10px;margin-bottom:40px;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
  border:1px solid #ddd;
}
input, textarea, select{
  padding:12px;border:1px solid #ccc;border-radius:6px;
  width:100%;font-size:1rem;background:#f9f9f9;
}
textarea{resize:vertical;min-height:80px;}
button{
  background:#007bff;border:none;color:#fff;
  padding:12px;border-radius:6px;font-weight:bold;
  cursor:pointer;transition:0.3s;
}
button:hover{background:#0056b3;}

/* ✅ Table Styling */
.table-wrapper{
  background:#fff;
  padding:20px;border-radius:12px;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
  border:1px solid #ddd;
  overflow-x:auto;
}
table{
  width:100%;border-collapse:collapse;
}
th, td{
  padding:12px;text-align:center;border-bottom:1px solid #eee;
}
th{
  background:#007bff;color:#fff;text-transform:uppercase;
  letter-spacing:0.5px;
}
tbody tr:nth-child(even){
  background:#f2f2f2;
}
tbody tr:hover{
  background:#e9f2ff;
  transition:0.3s;
}
footer{
  margin-top:30px;text-align:center;color:#666;font-size:0.9rem;
}
@media(max-width:768px){
  body{flex-direction:column;}
  .sidebar{width:100%;flex-direction:row;overflow-x:auto;}
  .sidebar a{flex:1;text-align:center;margin:0 5px;}
  .content{padding:15px;}
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>Car Sales Admin</h2>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="customers.php" class="active">👥 Customers</a>
  <a href="inventory.php">🚗 Inventories</a>
  <a href="sales.php">💰 Sales</a>
  <a href="reports.php">📊 Reports</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- Content -->
<div class="content">
  <header>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['admin_username']); ?> 👋</h1>
  </header>

  <h2>👥 Customer Management Panel</h2>

  <!-- Add Customer -->
  <form method="POST">
    <h3>Add New Customer</h3>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <button type="submit" name="add_customer">➕ Add Customer</button>
  </form>

  <!-- Send Message -->
  <form method="POST">
    <h3>Send Message to Customer</h3>
    <select name="customer_id" required>
      <option value="">-- Select Customer --</option>
      <?php while($row = $customerList->fetch_assoc()): ?>
      <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?></option>
      <?php endwhile; ?>
    </select>
    <input type="text" name="subject" placeholder="Message Subject" required>
    <textarea name="msg" placeholder="Type your message here..." required></textarea>
    <button type="submit" name="send_message">📨 Send Message</button>
  </form>

  <!-- Registered Customers Table -->
  <h3>👥 Registered Customers</h3>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
        </tr>
      </thead>
      <tbody>
      <?php
      if ($customers && $customers->num_rows > 0):
        while ($row = $customers->fetch_assoc()):
      ?>
        <tr>
          <td><?= $row['id']; ?></td>
          <td><?= htmlspecialchars($row['full_name']); ?></td>
          <td><?= htmlspecialchars($row['email']); ?></td>
          <td><?= htmlspecialchars($row['phone']); ?></td>
        </tr>
      <?php
        endwhile;
      else:
      ?>
        <tr><td colspan="4" style="color:#999;">No customers found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <footer>
    © <?= date('Y') ?> Melon Car Sales Management System
  </footer>
</div>

</body>
</html>
