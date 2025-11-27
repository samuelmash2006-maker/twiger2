<?php
// homepage.php — Twiger Inventory System Home
session_start();
require 'db.php';

// Stats
$inv_count = $conn->query("SELECT COUNT(*) AS total FROM inventory")->fetch_assoc()['total'] ?? 0;
$staff_count = $conn->query("SELECT COUNT(*) AS total FROM staff")->fetch_assoc()['total'] ?? 0;
$events_count = $conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()['total'] ?? 0;

// Low inventory items
$low_inv = $conn->query("SELECT item_name, quantity FROM inventory WHERE quantity <= 5 ORDER BY quantity ASC LIMIT 5");

// Recent events (correct column names)
$recent_events = $conn->query("SELECT title, date, location FROM events ORDER BY date DESC LIMIT 5");

// Recent staff
$recent_staff = $conn->query("SELECT name, role FROM staff ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0f0f0f,#1a1a1a);color:#eee;font-family:'Segoe UI',sans-serif;}
.navbar{background-color:rgba(15,15,15,0.85);box-shadow:0 0 10px #00ffe7;border-bottom:1px solid #00ffe7;}
.navbar-brand{color:#00ffe7 !important;font-weight:bold;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
.hero{height:50vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;}
.hero h1{font-size:3rem;color:#00ffe7;text-shadow:0 0 15px #00ffe7;}
.hero p{font-size:1.2rem;color:#ccc;margin-bottom:30px;}
.card{background-color:rgba(0,0,0,0.7);border:none;border-radius:16px;box-shadow:0 0 15px rgba(0,255,231,0.2);color:#fff;transition:transform 0.3s, box-shadow 0.3s;cursor:pointer;}
.card:hover{transform:translateY(-5px);box-shadow:0 0 25px #00ffe7;}
.card h5{color:#00ffe7;}
.card .count{font-size:2rem;font-weight:bold;}
.alert-low{background-color:rgba(255,0,0,0.1);border-left:5px solid red;color:#ff6666;font-weight:bold;}
footer{margin-top:50px;text-align:center;color:#ccc;font-size:0.9rem;text-shadow:0 0 5px #00ffe7;}
.table-dark{background-color:rgba(0,0,0,0.7);}
ul{padding-left:20px;}
ul li{margin-bottom:8px;}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark px-3">
<a class="navbar-brand" href="homepage.php"><i class="fa-solid fa-hippo me-2"></i>Twiger</a>
<span class="text-light ms-auto">
Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?> (<?= htmlspecialchars($_SESSION['user_role'] ?? ''); ?>)
</span>
<a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
</nav>

<!-- Hero Section -->
<section class="hero">
<h1>🚀 Welcome to Twiger Inventory</h1>
<p>Manage your events, staff, and inventory seamlessly in one system.</p>
<a href="dashboard.php" class="btn btn-warning btn-lg"><i class="fa-solid fa-chart-line me-2"></i>Go to Dashboard</a>
</section>

<!-- Quick Stats -->
<div class="container py-5">
<div class="row g-4">
<div class="col-md-3">
<div class="card text-center p-3" onclick="window.location.href='inventory.php'">
<h5>Inventory</h5>
<p class="count"><?= $inv_count; ?></p>
<a href="inventory.php" class="btn btn-warning btn-sm">View Inventory</a>
</div>
</div>
<div class="col-md-3">
<div class="card text-center p-3" onclick="window.location.href='staff.php'">
<h5>Staff</h5>
<p class="count"><?= $staff_count; ?></p>
<a href="staff.php" class="btn btn-warning btn-sm">View Staff</a>
</div>
</div>
<div class="col-md-3">
<div class="card text-center p-3" onclick="window.location.href='events.php'">
<h5>Events</h5>
<p class="count"><?= $events_count; ?></p>
<a href="events.php" class="btn btn-warning btn-sm">View Events</a>
</div>
</div>
<div class="col-md-3">
<div class="card text-center p-3" onclick="window.location.href='reports.php'">
<h5>Reports</h5>
<p class="count"><?= $inv_count + $staff_count + $events_count; ?></p>
<a href="reports.php" class="btn btn-warning btn-sm">View Reports</a>
</div>
</div>
</div>
</div>

<!-- Low Inventory Notifications -->
<div class="container mb-5">
<h4 class="text-warning">⚠️ Low Inventory Items</h4>
<?php if($low_inv->num_rows>0): ?>
<table class="table table-dark table-hover">
<thead>
<tr><th>Item Name</th><th>Quantity</th></tr>
</thead>
<tbody>
<?php while($item=$low_inv->fetch_assoc()): ?>
<tr><td><?= htmlspecialchars($item['item_name']); ?></td><td><?= htmlspecialchars($item['quantity']); ?></td></tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<p class="alert-low">All inventory levels are sufficient.</p>
<?php endif; ?>
</div>

<!-- Recent Events & Staff -->
<div class="container mb-5">
<div class="row g-4">
<div class="col-md-6">
<div class="card p-3">
<h5>Recent Events</h5>
<?php if($recent_events->num_rows>0): ?>
<ul>
<?php while($ev=$recent_events->fetch_assoc()): ?>
<li><?= htmlspecialchars($ev['title']); ?> — <?= date('d M Y', strtotime($ev['date'])); ?> (<?= htmlspecialchars($ev['location']); ?>)</li>
<?php endwhile; ?>
</ul>
<?php else: ?>
<p>No recent events.</p>
<?php endif; ?>
</div>
</div>
<div class="col-md-6">
<div class="card p-3">
<h5>Recently Added Staff</h5>
<?php if($recent_staff->num_rows>0): ?>
<ul>
<?php while($st=$recent_staff->fetch_assoc()): ?>
<li><?= htmlspecialchars($st['name']); ?> (<?= htmlspecialchars($st['role']); ?>)</li>
<?php endwhile; ?>
</ul>
<?php else: ?>
<p>No new staff members.</p>
<?php endif; ?>
</div>
</div>
</div>
</div>

<footer>
<p>© <?= date('Y'); ?> Twiger Event Planners — Inventory System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Card hover & click animations
document.querySelectorAll('.card').forEach(card=>{
    card.addEventListener('click', ()=>{
        card.style.boxShadow='0 0 25px #00ffe7';
        setTimeout(()=>{card.style.boxShadow='0 0 15px rgba(0,255,231,0.2)';},500);
    });
});
</script>
</body>
</html>
