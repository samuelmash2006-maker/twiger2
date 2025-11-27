<?php
session_start();
require 'db.php';

// Filters
$location = $_GET['location'] ?? '';
$role     = $_GET['role'] ?? '';
$status   = $_GET['status'] ?? '';

// Inventory Summary — only count items
$inv_sql = "SELECT status, COUNT(*) AS item_count FROM inventory WHERE 1";
if ($status) {
    $inv_sql .= " AND status = '" . $conn->real_escape_string($status) . "'";
}
$inv_sql .= " GROUP BY status";
$inv_result = $conn->query($inv_sql);

$inventory_status = [];
if ($inv_result) {
    while ($row = $inv_result->fetch_assoc()) {
        $statusKey = $row['status'] ?? 'Unknown';
        $inventory_status[$statusKey] = (int)$row['item_count'];
    }
}

// Staff Summary
$staff_sql = "SELECT role, COUNT(*) AS count FROM staff WHERE 1";
if ($role) $staff_sql .= " AND role = '" . $conn->real_escape_string($role) . "'";
$staff_result = $conn->query($staff_sql);
$staff_roles = [];
if ($staff_result) {
    while ($row = $staff_result->fetch_assoc()) {
        $staff_roles[$row['role']] = (int)$row['count'];
    }
}

// Events Summary
$event_sql = "SELECT location, COUNT(*) AS count FROM events WHERE 1";
if ($location) $event_sql .= " AND location LIKE '%" . $conn->real_escape_string($location) . "%'";
$event_sql .= " GROUP BY location";
$event_result = $conn->query($event_sql);
$events_by_location = [];
if ($event_result) {
    while ($row = $event_result->fetch_assoc()) {
        $events_by_location[$row['location']] = (int)$row['count'];
    }
}

// Upcoming Events
$upcoming_sql = "SELECT title, location, date, description FROM events WHERE date >= CURDATE() ORDER BY date ASC";
$upcoming_result = $conn->query($upcoming_sql);
$upcoming_events = [];
if ($upcoming_result) {
    while ($row = $upcoming_result->fetch_assoc()) {
        $upcoming_events[] = $row;
    }
}
?>
<!-- HTML starts here -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Reports</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {background: linear-gradient(135deg,#0f0f0f,#1a1a1a); color:#eee; font-family:'Segoe UI', sans-serif;}
.navbar {background-color: rgba(15,15,15,0.85); box-shadow:0 0 10px #00ffe7; border-bottom:1px solid #00ffe7;}
.navbar-brand {color:#00ffe7 !important; font-weight:bold; font-size:1.5rem; text-shadow:0 0 5px #00ffe7;}
h3 {color:#00ffe7; text-shadow:0 0 10px #00ffe7;}
.report-card {background-color: rgba(0,0,0,0.7); border-radius:16px; padding:30px; margin-bottom:30px; box-shadow:0 0 15px rgba(0,255,231,0.2);}
.form-control, select {background-color: rgba(255,255,255,0.05); color:#eee; border:1px solid #00ffe7;}
.form-control::placeholder {color:#aaa;}
.btn-warning {background-color:#00ffe7; color:#000; font-weight:bold; border:none; box-shadow:0 0 10px #00ffe7;}
.btn-outline-light {border-color:#00ffe7; color:#00ffe7;}
.btn-outline-light:hover {background-color:#00ffe7; color:#000;}
canvas {background: rgba(0,0,0,0.1); border-radius:10px; padding:10px;}
footer {margin-top:50px; text-align:center; color:#888;}
ul {padding-left:20px;}
ul li {margin-bottom:8px;}
.highlight {color:#ffcc00; font-weight:bold;}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark px-3">
<a class="navbar-brand" href="dashboard.php"><i class="fa-solid fa-hippo me-2"></i>Twiger</a>
<div class="ms-auto">
<a href="inventory.php" class="btn btn-sm btn-outline-light me-2">Inventory</a>
<a href="staff.php" class="btn btn-sm btn-outline-light me-2">Staff</a>
<a href="events.php" class="btn btn-sm btn-outline-light me-2">Events</a>
<a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
</div>
</nav>

<div class="container py-5">
<div class="text-center mb-5"><h3>📊 System Reports & Summaries</h3></div>

<!-- Filters -->
<form method="GET" class="mb-4">
<div class="row g-2">
<div class="col-md-3"><input type="text" class="form-control" name="location" placeholder="Event Location" value="<?=htmlspecialchars($location)?>"></div>
<div class="col-md-3">
<select name="role" class="form-control">
<option value="">All Staff Roles</option>
<option value="admin" <?= $role==='admin'?'selected':''?>>Admin</option>
<option value="staff" <?= $role==='staff'?'selected':''?>>Staff</option>
</select>
</div>
<div class="col-md-3">
<select name="status" class="form-control">
<option value="">All Inventory Status</option>
<option value="Available" <?= $status==='Available'?'selected':''?>>Available</option>
<option value="In Use" <?= $status==='In Use'?'selected':''?>>In Use</option>
<option value="Maintenance" <?= $status==='Maintenance'?'selected':''?>>Maintenance</option>
</select>
</div>
<div class="col-md-3 d-grid"><button class="btn btn-warning">Apply Filters</button></div>
</div>
</form>

<!-- Inventory Status -->
<div class="report-card">
<h5>📦 Inventory Status</h5>
<?php if($inventory_status): ?>
<ul>
<?php foreach($inventory_status as $s=>$c): ?>
<li><?=htmlspecialchars($s)?>: <strong><?= $c ?></strong> items</li>
<?php endforeach; ?>
</ul>
<canvas id="inventoryChart" height="150"></canvas>
<?php else: ?>
<p>No inventory records found.</p>
<?php endif; ?>
</div>


<!-- Staff Roles -->
<div class="report-card">
<h5>👥 Staff Roles</h5>
<?php if($staff_roles): ?>
<ul>
<?php foreach($staff_roles as $r=>$c): ?>
<li><?=htmlspecialchars($r)?>: <strong><?= $c ?></strong></li>
<?php endforeach; ?>
</ul>
<canvas id="staffChart" height="150"></canvas>
<?php else: ?>
<p>No staff records found.</p>
<?php endif; ?>
</div>

<!-- Events by Location -->
<div class="report-card">
<h5>📅 Events by Location</h5>
<?php if($events_by_location): ?>
<ul>
<?php foreach($events_by_location as $loc=>$c): ?>
<li><?=htmlspecialchars($loc)?>: <strong><?= $c ?></strong> events</li>
<?php endforeach; ?>
</ul>
<canvas id="eventsChart" height="150"></canvas>
<?php else: ?>
<p>No events found.</p>
<?php endif; ?>
</div>

<!-- Upcoming Events -->
<div class="report-card">
<h5>⏳ Upcoming Events</h5>
<?php if($upcoming_events): ?>
<ul>

      </ul>
    <?php else: ?>
      <p>No upcoming events found.</p>
    <?php endif; ?>
  </div>
</div>

<footer>
  <p>© <?= date('Y'); ?> Twiger Event Planners — Reports System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if (!empty($inventory_status)): ?>
new Chart(document.getElementById('inventoryChart').getContext('2d'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_keys($inventory_status)) ?>,
    datasets: [{
      label: 'Item Count',
      data: <?= json_encode(array_values($inventory_status)) ?>,
      backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40']
    }]
  }
});
<?php endif; ?>


<?php if (!empty($staff_roles)): ?>
new Chart(document.getElementById('staffChart').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_keys($staff_roles)) ?>,
    datasets: [{
      label: 'Staff Count',
      data: <?= json_encode(array_values($staff_roles)) ?>,
      backgroundColor: '#00ffe7'
    }]
  },
  options: { indexAxis: 'y' }
});
<?php endif; ?>

<?php if (!empty($events_by_location)): ?>
new Chart(document.getElementById('eventsChart').getContext('2d'), {
  type: 'pie',
  data: {
    labels: <?= json_encode(array_keys($events_by_location)) ?>,
    datasets: [{
      data: <?= json_encode(array_values($events_by_location)) ?>,
      backgroundColor: ['#ffee00ff','#00bcd4','#00801cff','#004b54','#00a6b0','#0097a7']
    }]
  }
});
<?php endif; ?>

// Hover effect for report cards
document.querySelectorAll('.report-card').forEach(card => {
  card.addEventListener('mouseenter', () => { card.style.boxShadow = '0 0 20px #00ffe7'; });
  card.addEventListener('mouseleave', () => { card.style.boxShadow = '0 0 15px rgba(0,255,231,0.2)'; });
});
</script>

</body>
</html>
