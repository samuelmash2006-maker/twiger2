<?php
// events.php — Twiger Event Management
session_start();
require 'db.php';

$success = "";
$errors = [];

// Add Event (Admins only)
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        die("Access denied. Admins only.");
    }

    $title       = trim($_POST['title'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $date        = trim($_POST['date'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title && $location && $date) {
        $stmt = $conn->prepare("INSERT INTO events (title, location, date, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $location, $date, $description);
        if ($stmt->execute()) {
            $success = "Event added successfully!";
        } else {
            $errors[] = "Failed to add event.";
        }
        $stmt->close();
    } else {
        $errors[] = "Title, location, and date are required.";
    }
}

// Delete Event (Admins only)
if (isset($_GET['delete'])) {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        die("Access denied. Admins only.");
    }
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Event deleted successfully!";
    } else {
        $errors[] = "Failed to delete event.";
    }
    $stmt->close();
}

// Fetch events with optional filter
$filter_location = $_GET['location'] ?? '';
$filter_date     = $_GET['date'] ?? '';

$query = "SELECT * FROM events WHERE 1";
if ($filter_location) {
    $query .= " AND location LIKE '%".$conn->real_escape_string($filter_location)."%'";
}
if ($filter_date) {
    $query .= " AND date = '".$conn->real_escape_string($filter_date)."'";
}
$query .= " ORDER BY date ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Events</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0f0f0f,#1a1a1a);color:#eee;font-family:'Segoe UI',sans-serif;}
.navbar{background-color:rgba(15,15,15,0.85);box-shadow:0 0 10px #00ffe7;border-bottom:1px solid #00ffe7;}
.navbar-brand{color:#00ffe7 !important;font-weight:bold;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
h3{color:#00ffe7;text-shadow:0 0 10px #00ffe7;}
.form-control, .table{background-color:rgba(0,0,0,0.7);color:#fff;border:none;}
.form-control::placeholder{color:#aaa;}
.btn-warning{background-color:#00ffe7;color:#000;font-weight:bold;border:none;box-shadow:0 0 10px #00ffe7;}
.btn-outline-light, .btn-outline-danger{border-color:#00ffe7;color:#00ffe7;}
.btn-outline-light:hover, .btn-outline-danger:hover{background-color:#00ffe7;color:#000;}
.table-dark thead{background-color:#222;color:#00ffe7;text-shadow:0 0 5px #00ffe7;}
.table-dark tbody tr:hover{background-color:rgba(0,255,231,0.1);}
.alert{border-radius:0;font-weight:bold;}
footer{margin-top:50px;text-align:center;color:#888;}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark px-3">
<a class="navbar-brand" href="dashboard.php"><i class="fa-solid fa-hippo me-2"></i>Twiger</a>
<div class="ms-auto">
<a href="inventory.php" class="btn btn-sm btn-outline-light me-2">Inventory</a>
<a href="staff.php" class="btn btn-sm btn-outline-light me-2">Staff</a>
<a href="reports.php" class="btn btn-sm btn-outline-light me-2">Reports</a>
<a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
</div>
</nav>

<div class="container py-5">
<div class="text-center mb-5"><h3>📅 Event Management</h3></div>

<?php if($errors): ?>
<div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
<?php endif; ?>
<?php if($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
<?php endif; ?>

<!-- Add Event Form -->
<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?>
<form method="POST" class="mb-4">
<input type="hidden" name="action" value="add">
<div class="row g-2">
<div class="col-md-3"><input type="text" class="form-control" name="title" placeholder="Event Title" required></div>
<div class="col-md-3"><input type="text" class="form-control" name="location" placeholder="Location" required></div>
<div class="col-md-2"><input type="date" class="form-control" name="date" required></div>
<div class="col-md-3"><input type="text" class="form-control" name="description" placeholder="Description"></div>
<div class="col-md-1 d-grid"><button class="btn btn-warning">Add</button></div>
</div>
</form>
<?php endif; ?>

<!-- Filter Form -->
<form method="GET" class="mb-3">
<div class="row g-2">
<div class="col-md-4"><input type="text" class="form-control" name="location" placeholder="Filter by location" value="<?=htmlspecialchars($filter_location)?>"></div>
<div class="col-md-3"><input type="date" class="form-control" name="date" value="<?=htmlspecialchars($filter_date)?>"></div>
<div class="col-md-2 d-grid"><button class="btn btn-outline-light">Filter</button></div>
</div>
</form>

<!-- Events Table -->
<table class="table table-dark table-hover">
<thead>
<tr><th>#</th><th>Title</th><th>Location</th><th>Date</th><th>Description</th>
<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?><th>Actions</th><?php endif; ?>
</tr>
</thead>
<tbody>
<?php 
$i = 1; // sequential numbering
while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++; ?></td>
<td><?= htmlspecialchars($row['title']); ?></td>
<td><?= htmlspecialchars($row['location']); ?></td>
<td><?= htmlspecialchars($row['date']); ?></td>
<td><?= htmlspecialchars($row['description']); ?></td>
<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?>
<td>
<a href="events.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger"
onclick="return confirm('Delete this event?');"><i class="fa-solid fa-trash"></i> Delete</a>
</td>
<?php endif; ?>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<footer>
<p>© <?= date('Y'); ?> Twiger Event Planners — Events System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Table row hover effect
document.querySelectorAll('.table-hover tbody tr').forEach(row=>{
row.addEventListener('mouseenter', ()=>{row.style.backgroundColor='rgba(0,255,231,0.15)';});
row.addEventListener('mouseleave', ()=>{row.style.backgroundColor='';});
});
</script>
</body>
</html>
