<?php
// dashboard.php — Twiger Inventory Dashboard with Reports Button
session_start();
require 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['is_authenticated'])) {
    header('Location: login.php');
    exit;
}

// Fetch summary counts
$inventoryCount = $conn->query("SELECT COUNT(*) as total FROM inventory")->fetch_assoc()['total'] ?? 0;
$staffCount     = $conn->query("SELECT COUNT(*) as total FROM staff")->fetch_assoc()['total'] ?? 0;
$eventsCount    = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'] ?? 0;

// Latest 5 inventory items
$latestInventory = $conn->query("SELECT item_name, status, location FROM inventory ORDER BY id DESC LIMIT 5");

// Latest 5 events
$latestEvents = $conn->query("SELECT title, date, location FROM events ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0f0f0f,#1a1a1a);color:#eee;font-family:'Segoe UI',sans-serif;}
.navbar{background-color:rgba(15,15,15,0.85);box-shadow:0 0 10px #00ffe7;border-bottom:1px solid #00ffe7;}
.navbar-brand{color:#00ffe7 !important;font-weight:bold;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
h3{color:#00ffe7;text-shadow:0 0 10px #00ffe7;}
.card{background-color:rgba(0,0,0,0.7);border:none;border-radius:16px;box-shadow:0 0 20px rgba(0,255,231,0.2);color:#eee;}
.card:hover{box-shadow:0 0 25px #00ffe7;}
.table{background-color:rgba(0,0,0,0.7);color:#eee;}
.table thead{background-color:rgba(0,255,231,0.1);color:#00ffe7;}
.btn-outline-light{border-color:#00ffe7;color:#00ffe7;}
.btn-outline-light:hover{background-color:#00ffe7;color:#000;}
footer{margin-top:50px;text-align:center;color:#888;}
</style>
</head>
<body>

<nav class="navbar navbar-dark px-3">
<a class="navbar-brand" href="#"><i class="fa-solid fa-hippo me-2"></i>Twiger</a>
<div class="ms-auto">
<span class="text-light">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> (<?= htmlspecialchars($_SESSION['user_role']) ?>)</span>
<a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
</div>
</nav>

<div class="container py-5">
<h3 class="mb-4">📊 Dashboard Overview</h3>

<!-- Overview Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="fa-solid fa-box fa-2x mb-2"></i>
            <h5>Inventory Items</h5>
            <h2><?= $inventoryCount ?></h2>
            <a href="inventory.php" class="btn btn-outline-light btn-sm mt-2">View All</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="fa-solid fa-users fa-2x mb-2"></i>
            <h5>Staff Members</h5>
            <h2><?= $staffCount ?></h2>
            <a href="staff.php" class="btn btn-outline-light btn-sm mt-2">View All</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="fa-solid fa-calendar-days fa-2x mb-2"></i>
            <h5>Events</h5>
            <h2><?= $eventsCount ?></h2>
            <a href="events.php" class="btn btn-outline-light btn-sm mt-2">View All</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="fa-solid fa-file-lines fa-2x mb-2"></i>
            <h5>Reports</h5>
            <h2>📊</h2>
            <a href="reports.php" class="btn btn-outline-light btn-sm mt-2">View Reports</a>
        </div>
    </div>
</div>

<!-- Latest Inventory Table -->
<div class="row">
<div class="col-md-6 mb-4">
<div class="card p-3">
<h5>Latest Inventory</h5>
<table class="table table-hover">
<thead><tr><th>Item</th><th>Status</th><th>Location</th></tr></thead>
<tbody>
<?php while($row = $latestInventory->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['item_name']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<!-- Upcoming Events Table -->
<div class="col-md-6 mb-4">
<div class="card p-3">
<h5>Upcoming Events</h5>
<table class="table table-hover">
<thead><tr><th>Title</th><th>Date</th><th>Location</th></tr></thead>
<tbody>
<?php while($row = $latestEvents->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['date']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>

</div>

<footer>
<p>© <?= date('Y') ?> Twiger Event Planners — Dashboard</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Card hover animation
document.querySelectorAll('.card').forEach(card=>{
    card.addEventListener('mouseenter',()=>{card.style.boxShadow='0 0 25px #00ffe7';});
    card.addEventListener('mouseleave',()=>{card.style.boxShadow='0 0 20px rgba(0,255,231,0.2)';});
});
</script>
</body>
</html>
