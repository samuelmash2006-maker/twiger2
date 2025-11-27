<?php
// staff.php — Twiger Staff Management (fixed)
session_start();
require __DIR__.'/db.php';

$success = "";
$errors = [];

// Helper: is admin
function is_admin() {
    return (($_SESSION['user_role'] ?? '') === 'admin');
}

// Helper: sanitize output
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Add Staff (Admins only) with duplicate email check
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    if (!is_admin()) die("Access denied.");
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $role  = trim($_POST['role'] ?? 'staff');

    if ($name && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT COUNT(*) FROM staff WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            $errors[] = "Email already exists. Use a unique email.";
        } else {
            $stmt = $conn->prepare("INSERT INTO staff(name, email, role) VALUES(?,?,?)");
            $stmt->bind_param("sss", $name, $email, $role);
            if ($stmt->execute()) {
                $success = "Staff member added successfully!";
            } else {
                $errors[] = "Failed to add staff. Please try again.";
            }
            $stmt->close();
        }
    } else {
        $errors[] = "Valid name and email required.";
    }
}

// Edit Staff (Admins only) with duplicate email check (excluding current ID)
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    if (!is_admin()) die("Access denied.");
    $id    = intval($_POST['id'] ?? 0);
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $role  = trim($_POST['role'] ?? 'staff');

    if ($id && $name && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check duplicate email excluding current record
        $stmt = $conn->prepare("SELECT COUNT(*) FROM staff WHERE email = ? AND id <> ?");
        $stmt->bind_param("si", $email, $id);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            $errors[] = "Email already exists for another staff member.";
        } else {
            $stmt = $conn->prepare("UPDATE staff SET name = ?, email = ?, role = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $email, $role, $id);
            if ($stmt->execute()) {
                $success = "Staff member updated successfully!";
            } else {
                $errors[] = "Failed to update staff. Please try again.";
            }
            $stmt->close();
        }
    } else {
        $errors[] = "Valid name and email required.";
    }
}

// Delete Staff (Admins only)
if (isset($_GET['delete'])) {
    if (!is_admin()) die("Access denied.");
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Staff member deleted successfully!";
    } else {
        $errors[] = "Failed to delete staff. Please try again.";
    }
    $stmt->close();
}

// Fetch all staff (ordered by newest first)
$result = $conn->query("SELECT id, name, email, role FROM staff ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { background:linear-gradient(135deg,#0f0f0f,#1a1a1a); color:#eee; font-family:'Segoe UI',sans-serif;}
.navbar {background: rgba(15,15,15,0.85); box-shadow:0 0 10px #00ffe7; border-bottom:1px solid #00ffe7;}
.navbar-brand{font-weight:bold;color:#00ffe7 !important;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
h3{color:#00ffe7;text-shadow:0 0 10px #00ffe7;font-size:2rem;}
.card,.table{background:rgba(0,0,0,0.7);border:none;border-radius:10px;box-shadow:0 0 15px rgba(0,255,231,0.2);}
.table thead{background:rgba(0,255,231,0.1);color:#00ffe7;text-shadow:0 0 5px #00ffe7;}
.table-hover tbody tr:hover{background:rgba(0,255,231,0.1);}
.btn-warning{background:#00ffe7;color:#000;font-weight:bold;border:none;box-shadow:0 0 10px #00ffe7;}
.btn-outline-light,.btn-outline-danger{border-color:#00ffe7;color:#00ffe7;font-weight:bold;}
.btn-outline-light:hover,.btn-outline-danger:hover{background:#00ffe7;color:#000;}
.form-control,select{background-color:rgba(255,255,255,0.1);border:1px solid #00ffe7;color:#eee;}
.form-control::placeholder{color:#ccc;}
.alert{border-radius:0;font-weight:bold;background:rgba(0,255,231,0.1);border-left:5px solid #00ffe7;color:#00ffe7;}
footer{margin-top:50px;text-align:center;color:#ccc;font-size:0.9rem;text-shadow:0 0 5px #00ffe7;}
</style>
</head>
<body>
<nav class="navbar navbar-dark px-3">
  <span class="navbar-brand">Twiger Event Planners</span>
  <span class="text-light">Welcome, <?=e($_SESSION['user_name'] ?? 'Guest');?> (<?=e($_SESSION['user_role'] ?? '');?>)</span>
  <a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
</nav>

<div class="container py-5">
  <div class="text-center mb-5">
    <h3>👥 Staff Management</h3>
    <p style="color:#ccc;">Manage your team across locations</p>
  </div>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $e) echo "<div>".e($e)."</div>"; ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success"><?=e($success);?></div>
  <?php endif; ?>

  <?php if (is_admin()): ?>
  <form method="POST" class="mb-4">
    <input type="hidden" name="action" value="add">
    <div class="row g-2">
      <div class="col-md-4"><input type="text" class="form-control" name="name" placeholder="Full Name" required></div>
      <div class="col-md-4"><input type="email" class="form-control" name="email" placeholder="Email" required></div>
      <div class="col-md-3">
        <select class="form-control" name="role">
          <option value="admin">Admin</option>
          <option value="staff" selected>Staff</option>
        </select>
      </div>
      <div class="col-md-1 d-grid"><button class="btn btn-warning"><i class="fa-solid fa-plus"></i> Add</button></div>
    </div>
  </form>
  <?php endif; ?>

  <table class="table table-dark table-hover">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Role</th>
        <?php if (is_admin()): ?><th>Actions</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1; // clean sequential numbering
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $i++; ?></td>
        <td><?= e($row['name']); ?></td>
        <td><?= e($row['email']); ?></td>
        <td><?= e($row['role']); ?></td>
        <?php if (is_admin()): ?>
        <td>
          <button
            class="btn btn-sm btn-outline-light"
            data-id="<?= (int)$row['id']; ?>"
            data-name="<?= e($row['name']); ?>"
            data-email="<?= e($row['email']); ?>"
            data-role="<?= e($row['role']); ?>"
            onclick="openEditModal(this)"
          >
            <i class="fa-solid fa-pen"></i> Edit
          </button>
          <a href="staff.php?delete=<?= (int)$row['id']; ?>" class="btn btn-sm btn-outline-danger"
             onclick="return confirm('Delete this staff member?');">
            <i class="fa-solid fa-trash"></i> Delete
          </a>
        </td>
        <?php endif; ?>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light p-3">
      <form method="POST">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="edit_id">
        <div class="mb-2"><input type="text" class="form-control" name="name" id="edit_name" placeholder="Full Name" required></div>
        <div class="mb-2"><input type="email" class="form-control" name="email" id="edit_email" placeholder="Email" required></div>
        <div class="mb-2">
          <select class="form-control" name="role" id="edit_role">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
          </select>
        </div>
        <div class="d-grid"><button class="btn btn-warning">Update Staff</button></div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Safe modal population using data-* attributes
function openEditModal(btn){
  document.getElementById('edit_id').value   = btn.getAttribute('data-id');
  document.getElementById('edit_name').value = btn.getAttribute('data-name');
  document.getElementById('edit_email').value= btn.getAttribute('data-email');
  document.getElementById('edit_role').value = btn.getAttribute('data-role');
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
</body>
</html>
