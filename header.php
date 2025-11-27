<?php
session_start();
if(!isset($_SESSION['is_authenticated']) || !$_SESSION['is_authenticated']){
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Twiger System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#0f0f0f,#1a1a1a); color:#eee; font-family:'Segoe UI',sans-serif; }
.navbar { background-color: rgba(15,15,15,0.85); box-shadow:0 0 10px #00ffe7; border-bottom:1px solid #00ffe7; }
.navbar-brand { font-weight:bold; color:#00ffe7!important; font-size:1.5rem; text-shadow:0 0 5px #00ffe7; }
.btn-neon { background-color:#00ffe7; color:#000; font-weight:bold; border:none; box-shadow:0 0 10px #00ffe7; }
.btn-neon:hover { background-color:#00e0d0; color:#000; }
.form-control, select { background-color: rgba(255,255,255,0.05); border:1px solid #00ffe7; color:#eee; }
.form-control::placeholder { color:#aaa; }
.alert { border-radius:0; font-weight:bold; }
footer { margin-top:50px; text-align:center; color:#888; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark px-3">
<a class="navbar-brand" href="dashboard.php"><i class="fa-solid fa-hippo me-2"></i>Twiger</a>
<div class="collapse navbar-collapse">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="inventory.php">Inventory</a></li>
<li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
<li class="nav-item"><a class="nav-link" href="staff.php">Staff</a></li>
<li class="nav-item"><a class="nav-link" href="reports.php">Reports</a></li>
</ul>
</div>
<span class="text-light me-3">Welcome, <?=htmlspecialchars($_SESSION['user_name']??'Guest');?> (<?=htmlspecialchars($_SESSION['user_role']??'');?>)</span>
<a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
</nav>
