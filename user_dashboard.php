<?php
// user_dashboard.php
// Save as UTF-8 without BOM and place at melon/user_dashboard.php

// start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// includes
require_once __DIR__ . '/db_connect.php';
if (file_exists(__DIR__ . '/auto_fix_car_images.php')) {
    require_once __DIR__ . '/auto_fix_car_images.php';
    if (function_exists('auto_fix_car_images')) {
        // keep this optional (won't break if not present)
        @auto_fix_car_images($conn);
    }
}

// require login
if (!isset($_SESSION['customer_id'])) {
    header('Location: user_login.php');
    exit();
}

$customer_id = (int) $_SESSION['customer_id'];
$msg = '';

// fetch user
$user = null;
if ($stmt = $conn->prepare("SELECT * FROM customers WHERE id = ? LIMIT 1")) {
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// handle buy (keeps GET for compatibility but uses prepared statements)
if (isset($_GET['buy'])) {
    $car_id = (int) $_GET['buy'];

    // check availability and price
    if ($carStmt = $conn->prepare("SELECT id, price FROM car WHERE id = ? AND status = 'available' LIMIT 1")) {
        $carStmt->bind_param("i", $car_id);
        $carStmt->execute();
        $carRow = $carStmt->get_result()->fetch_assoc();
        $carStmt->close();

        if ($carRow) {
            $price = (float) $carRow['price'];

            // insert sale
            if ($ins = $conn->prepare("INSERT INTO sales (car_id, customer_id, amount, sale_date) VALUES (?, ?, ?, NOW())")) {
                $ins->bind_param("iid", $car_id, $customer_id, $price);
                if ($ins->execute()) {
                    $msg = "✅ Purchase successful! Thank you.";
                    // mark car sold (optional)
                    $upd = $conn->prepare("UPDATE car SET status = 'sold' WHERE id = ?");
                    if ($upd) {
                        $upd->bind_param("i", $car_id);
                        $upd->execute();
                        $upd->close();
                    }
                } else {
                    $msg = "❌ Error processing purchase.";
                }
                $ins->close();
            } else {
                $msg = "❌ Database error (insert).";
            }
        } else {
            $msg = "❌ The selected car is not available.";
        }
    } else {
        $msg = "❌ Database error (car lookup).";
    }
}

// fetch purchases (prepared)
$purchases = [];
if ($ps = $conn->prepare("
    SELECT s.id AS sale_id, c.name, c.model, c.year, c.price, s.amount, s.sale_date
    FROM sales s
    LEFT JOIN car c ON s.car_id = c.id
    WHERE s.customer_id = ?
    ORDER BY s.sale_date DESC
")) {
    $ps->bind_param("i", $customer_id);
    $ps->execute();
    $purchases = $ps->get_result();
    $ps->close();
}

// fetch available cars
$cars = $conn->query("SELECT * FROM car WHERE status = 'available' ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>User Dashboard</title>
<style>
/* reset + layout */
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;width:100%;font-family:Inter,system-ui,Arial,sans-serif;color:#fff;background:
 linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
 url('images/cars/dashboard_bg_new.jpeg') center/cover fixed;}
/* top nav */
.top-bar{position:fixed;top:0;left:0;right:0;display:flex;justify-content:center;gap:12px;padding:14px;background:rgba(0,0,0,0.85);z-index:50}
.top-bar a{background:#1976D2;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none;font-weight:600;transition:all .18s}
.top-bar a:hover{transform:translateY(-2px);background:#1565c0}

/* page main fills viewport below top nav */
.main{min-height:calc(100vh - 64px);padding-top:72px;padding-bottom:32px;display:flex;flex-direction:column;align-items:stretch}

/* dashboard is full-width content (no narrow center column) */
.dashboard{width:100%;display:flex;flex-direction:column;gap:28px;padding:24px}

/* profile (full-width) */
.profile{background:rgba(255,255,255,0.06);padding:18px;border-radius:12px;display:flex;flex-direction:column;gap:8px}
.profile h2{font-size:22px;color:#fff;margin-bottom:6px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:8px}
.profile p{font-size:15px;color:#e6f7ff}

/* purchases row full width table */
.purchases{background:rgba(255,255,255,0.04);padding:18px;border-radius:12px}
.purchases h3{font-size:18px;margin-bottom:8px}
.purchases table{width:100%;border-collapse:collapse;color:#fff}
.purchases th,.purchases td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;font-size:14px}
.purchases th{background:rgba(0,0,0,0.4);text-transform:uppercase}

/* cars grid: full width, responsive */
.available-cars{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px}
.car{background:rgba(0,0,0,0.7);padding:14px;border-radius:12px;text-align:center;display:flex;flex-direction:column;justify-content:space-between;gap:12px}
.car img{width:100%;height:180px;object-fit:cover;border-radius:8px}
.car h3{font-size:16px;margin:6px 0}
.car p{font-size:14px;margin:4px 0;color:#dbefff}
.car form{margin-top:auto}
.car button{background:#2e7d32;color:#fff;border:none;padding:10px 14px;border-radius:8px;cursor:pointer;font-weight:600}
.car button:hover{background:#276628}

/* message */
.msg{padding:10px 12px;border-radius:8px;background:rgba(255,235,59,0.12);color:#ffeb3b;text-align:center;margin-bottom:6px;font-weight:600}

/* small screens */
@media (max-width:720px){
  .top-bar{padding:10px;gap:8px}
  .profile h2{font-size:18px}
  .car img{height:160px}
}
</style>
</head>
<body>

<div class="top-bar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="user_cars.php">🚗 Buy Cars</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<main class="main">
  <section class="dashboard">

    <?php if ($msg): ?>
      <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <section class="profile" aria-labelledby="profile-heading">
      <h2 id="profile-heading">👤 Welcome, <?= htmlspecialchars($user['full_name'] ?? 'User') ?></h2>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? '-') ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?? '-') ?></p>
      <p><strong>Member since:</strong> <?= htmlspecialchars(!empty($user['created_at']) ? date("F d, Y", strtotime($user['created_at'])) : '-') ?></p>
    </section>

    <section class="purchases" aria-labelledby="purchases-heading">
      <h3 id="purchases-heading">Your Purchases</h3>
      <?php if ($purchases && $purchases->num_rows > 0): ?>
        <table role="table">
          <thead>
            <tr>
              <th>Car</th><th>Model</th><th>Year</th><th>Price</th><th>Paid</th><th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($r = $purchases->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['model']) ?></td>
                <td><?= htmlspecialchars($r['year']) ?></td>
                <td>$<?= number_format((float)$r['price'],2) ?></td>
                <td>$<?= number_format((float)$r['amount'],2) ?></td>
                <td><?= htmlspecialchars($r['sale_date']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>You haven't made any purchases yet.</p>
      <?php endif; ?>
    </section>

    <section class="available-cars" aria-labelledby="cars-heading">
      <h3 id="cars-heading" style="grid-column:1/-1;color:#fff;margin-bottom:8px">Available Cars</h3>
      <?php if ($cars && $cars->num_rows > 0): ?>
        <?php while ($car = $cars->fetch_assoc()): ?>
          <article class="car" role="article">
            <img src="<?= htmlspecialchars($car['image'] ?: 'images/cars/no_image.jpeg') ?>" alt="<?= htmlspecialchars($car['name']) ?>">
            <div>
              <h3><?= htmlspecialchars($car['name'] . ' (' . $car['model'] . ')') ?></h3>
              <p>Year: <?= htmlspecialchars($car['year']) ?></p>
              <p><strong>Price: $<?= number_format((float)$car['price'],2) ?></strong></p>
            </div>
            <form method="get" style="margin-top:10px;">
              <input type="hidden" name="buy" value="<?= (int)$car['id'] ?>">
              <button type="submit">Buy Now</button>
            </form>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="grid-column:1/-1">No cars available at the moment.</p>
      <?php endif; ?>
    </section>

  </section>
</main>

</body>
</html>
