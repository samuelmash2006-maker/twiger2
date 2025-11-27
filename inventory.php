<?php
// inventory.php — Twiger Inventory Management
session_start();
require 'db.php';

$success = "";
$errors = [];

// Add Item (Admins only)
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        die("Access denied. Admins only.");
    }
    $name     = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $status   = trim($_POST['status'] ?? 'Available');

    if ($name && $category && $quantity > 0 && $location) {
        $stmt = $conn->prepare("INSERT INTO inventory (item_name, category, quantity, location, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $name, $category, $quantity, $location, $status);
        $stmt->execute();
        $success = "Item added successfully!";
        $stmt->close();
    } else {
        $errors[] = "All fields are required and quantity must be positive.";
    }
}

// Edit Item (Admins only)
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        die("Access denied. Admins only.");
    }
    $id       = intval($_POST['id']);
    $name     = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $status   = trim($_POST['status'] ?? 'Available');

    $stmt = $conn->prepare("UPDATE inventory SET item_name=?, category=?, quantity=?, location=?, status=? WHERE id=?");
    $stmt->bind_param("ssissi", $name, $category, $quantity, $location, $status, $id);
    $stmt->execute();
    $success = "Item updated successfully!";
    $stmt->close();
}

// Delete Item (Admins only)
if (isset($_GET['delete'])) {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        die("Access denied. Admins only.");
    }
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $success = "Item deleted successfully!";
    $stmt->close();
}

// Fetch all items — format created_at to remove seconds/microseconds
$result = $conn->query("
    SELECT id, item_name, category, quantity, location, status,
    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') AS created_at
    FROM inventory
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Inventory</title>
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
.table-dark th, .table-dark td{border-color:#333;}
.table-dark thead{background-color:#222;}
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
<a href="staff.php" class="btn btn-sm btn-outline-light me-2">Staff</a>
<a href="events.php" class="btn btn-sm btn-outline-light me-2">Events</a>
<a href="reports.php" class="btn btn-sm btn-outline-light me-2">Reports</a>
<a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
</div>
</nav>

<div class="container py-5">
<div class="text-center mb-5"><h3>🚀 Inventory Management</h3></div>

<?php if($errors): ?>
<div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
<?php endif; ?>
<?php if($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?>
<form method="POST" class="mb-4">
<input type="hidden" name="action" value="add">
<div class="row g-2">
<div class="col-md-3"><input type="text" class="form-control" name="name" placeholder="Item Name" required></div>
<div class="col-md-2"><input type="text" class="form-control" name="category" placeholder="Category" required></div>
<div class="col-md-2"><input type="number" class="form-control" name="quantity" min="1" placeholder="Qty" required></div>
<div class="col-md-2"><input type="text" class="form-control" name="location" placeholder="Location" required></div>
<div class="col-md-2">
<select class="form-control" name="status">
<option value="Available">Available</option>
<option value="In Use">In Use</option>
<option value="Maintenance">Maintenance</option>
</select>
</div>
<div class="col-md-1 d-grid"><button class="btn btn-warning">Add</button></div>
</div>
</form>
<?php endif; ?>

<!-- Inventory Table -->
<table class="table table-dark table-hover">
<thead>
<tr><th>#</th><th>Item Name</th><th>Category</th><th>Quantity</th><th>Location</th><th>Status</th><th>Created</th>
<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?><th>Actions</th><?php endif; ?>
</tr>
</thead>
<tbody>
<?php 
$i = 1; // sequential numbering
while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++; ?></td>
<td><?= htmlspecialchars($row['item_name']); ?></td>
<td><?= htmlspecialchars($row['category']); ?></td>
<td><?= htmlspecialchars($row['quantity']); ?></td>
<td><?= htmlspecialchars($row['location']); ?></td>
<td><?= htmlspecialchars($row['status']); ?></td>
<td><?= htmlspecialchars($row['created_at']); ?></td>
<?php if(($_SESSION['user_role'] ?? '')==='admin'): ?>
<td>
<a href="inventory.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger"
onclick="return confirm('Delete this item?');"><i class="fa-solid fa-trash"></i> Delete</a>
</td>
<?php endif; ?>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<footer>
<p>© <?= date('Y'); ?> Twiger Event Planners — Inventory System</p>
</footer>

</body>
</html>
