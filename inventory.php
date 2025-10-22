<?php
session_start();

// ✅ Check admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// ✅ Database connection
$conn = new mysqli("localhost","root","", "admin_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// ✅ Delete or mark sold
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM car WHERE id=$id");
    header("Location: inventory.php?deleted=success");
    exit();
}

if(isset($_GET['sold'])){
    $id = intval($_GET['sold']);
    $conn->query("UPDATE car SET status='Sold' WHERE id=$id");
    header("Location: inventory.php?sold=success");
    exit();
}

// ✅ Search/filter
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM car WHERE name LIKE ? OR model LIKE ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$searchParam = "%$search%";
$stmt->bind_param("ss",$searchParam,$searchParam);
$stmt->execute();
$cars = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Car Inventory | Melon System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{display:flex;min-height:100vh;background:#f8f9fa;color:#333;}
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
    color:#333;text-decoration:none;padding:12px 15px;margin-bottom:10px;
    border-radius:6px;transition:0.3s;font-weight:500;
}
.sidebar a:hover,.sidebar a.active{
    background:#007bff;color:#fff;
}
.logout{
    background:#dc3545;text-align:center;padding:10px 0;border-radius:6px;margin-top:auto;color:#fff;
}
.logout:hover{background:#c82333;}
.content{flex:1;padding:25px;overflow-y:auto;}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;}
header h1{color:#007bff;text-align:center;}
.top-buttons{text-align:center;margin-bottom:20px;}
.top-buttons a{
    display:inline-block;padding:10px 18px;margin:5px;
    background:#17a2b8;color:#fff;border-radius:8px;text-decoration:none;
    font-weight:bold;transition:0.3s;
}
.top-buttons a:hover{background:#138496;}
form.search-form{margin-bottom:20px;text-align:center;}
form.search-form input[type="text"]{
    padding:10px 12px;border-radius:6px;border:1px solid #ccc;width:250px;margin-right:8px;
}
form.search-form button{
    padding:10px 15px;border-radius:6px;border:none;background:#007bff;color:#fff;
    font-weight:bold;cursor:pointer;transition:0.3s;
}
form.search-form button:hover{background:#0056b3;}
table{
    width:100%;border-collapse:collapse;margin-top:20px;background:#fff;
    border:1px solid #ccc;border-radius:8px;overflow:hidden;
}
th, td{
    padding:12px;text-align:center;border-bottom:1px solid #eee;
}
th{
    background:#007bff;color:#fff;font-weight:bold;
}
tr:nth-child(even){background:#f2f2f2;}
a.button{
    padding:6px 12px;border-radius:5px;color:#fff;text-decoration:none;font-weight:bold;
}
a.edit{background:#6c757d;}
a.sold{background:#28a745;}
a.delete{background:#dc3545;}
.message{
    padding:10px;background:#d4edda;color:#155724;margin-bottom:15px;
    border:1px solid #c3e6cb;border-radius:8px;text-align:center;
}
footer{text-align:center;color:#666;margin-top:25px;font-size:0.9rem;}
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
    <a href="inventory.php" class="active">🚗 Inventory</a>
    <a href="customers.php">👥 Customers</a>
    <a href="sales.php">💰 Sales</a>
    <a href="reports.php">📊 Reports</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- Content -->
<div class="content">
<header>
<h1>Welcome, <?= $_SESSION['admin_username']; ?> 👋</h1>
</header>

<?php
if(isset($_GET['deleted'])) echo '<div class="message">✅ Car deleted successfully!</div>';
if(isset($_GET['sold'])) echo '<div class="message">✅ Car marked as sold!</div>';
?>

<!-- Search Form -->
<form class="search-form" method="GET" action="inventory.php">
    <input type="text" name="search" placeholder="Search by name or model" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">🔍 Search</button>
</form>

<div class="top-buttons">
<a href="add_car.php">➕ Add Car</a>
<a href="customers.php">👥 Customers</a>
<a href="dashboard.php">📊 Dashboard</a>
<a href="logout.php">🚪 Logout</a>
</div>

<table>
<thead>
<tr>
<th>ID</th><th>Name</th><th>Model</th><th>Price</th><th>Status</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($cars->num_rows>0): ?>
<?php while($row=$cars->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['model']) ?></td>
<td>$<?= number_format($row['price'],2) ?></td>
<td><?= htmlspecialchars($row['status'] ?? 'Available') ?></td>
<td>
<a class="button edit" href="edit_car.php?id=<?= $row['id'] ?>">Edit</a>
<a class="button sold" href="inventory.php?sold=<?= $row['id'] ?>">Mark Sold</a>
<a class="button delete" href="inventory.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this car?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">🚘 No cars found for your search.</td></tr>
<?php endif; ?>
</tbody>
</table>

<footer>
© <?= date('Y') ?> Frank Sales Management System 
</footer>
</div>

</body>
</html>
<?php $conn->close(); ?>
