<?php
session_start();
require 'db.php';

$success = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'staff';

    if(!$name || !$email || !$password || !$role) $errors[]="All fields are required.";
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]="Invalid email format.";
    if(!in_array($role,['admin','staff'],true)) $errors[]="Invalid role selected.";

    if(!$errors){
        $stmt=$conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows>0) $errors[]="Email is already registered.";
        $stmt->close();
    }

    if(!$errors){
        $hash=password_hash($password,PASSWORD_DEFAULT);
        $stmt=$conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$name,$email,$hash,$role);
        if($stmt->execute()) $success="Account created successfully. You can log in now.";
        else $errors[]="Signup failed. Please try again.";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Signup</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0f0f0f,#1a1a1a);color:#eee;font-family:'Segoe UI',sans-serif;}
.navbar{background-color:rgba(15,15,15,0.85);box-shadow:0 0 10px #00ffe7;border-bottom:1px solid #00ffe7;}
.navbar-brand{color:#00ffe7 !important;font-weight:bold;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
.signup-card{background-color:rgba(0,0,0,0.7);border-radius:16px;padding:40px;box-shadow:0 0 20px rgba(0,255,231,0.2);}
.form-control{background-color:rgba(255,255,255,0.05);border:1px solid #00ffe7;color:#eee;}
.form-control::placeholder{color:#aaa;}
.form-control:focus{border-color:#00ffe7;box-shadow:0 0 10px #00ffe7;}
.btn-neon{background-color:#00ffe7;color:#000;font-weight:bold;border:none;box-shadow:0 0 10px #00ffe7;}
.btn-neon:hover{background-color:#00e0d0;color:#000;}
.toggle-password{cursor:pointer;position:absolute;right:16px;top:38px;color:#00ffe7;}
.alert{border-radius:0;font-weight:bold;}
.alert-danger{background-color: rgba(255, 0, 0, 0.1); border-left: 5px solid red; color: #ff6666;}
.alert-success{background-color: rgba(0, 255, 231, 0.1); border-left: 5px solid #00ffe7; color:#00ffe7;}
footer{background:#0b0f19;color:#9fb2a8;padding:20px 0;text-shadow:0 0 5px #00ffe7;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <span class="navbar-brand"><i class="fa-solid fa-hippo me-2"></i>Twiger</span>
  <div class="ms-auto">
    <a href="login.php" class="btn btn-sm btn-outline-light">Login</a>
  </div>
</nav>

<section class="py-5">
<div class="container"><div class="row justify-content-center"><div class="col-md-6">
<div class="signup-card">
<h3 class="text-center mb-4">📝 Create Your Account</h3>

<?php if($errors):?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif;?>
<?php if($success):?><div class="alert alert-success"><?=$success;?></div><?php endif;?>

<form method="POST">
<div class="mb-3">
<label for="name" class="form-label">Full Name</label>
<input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
</div>
<div class="mb-3">
<label for="email" class="form-label">Email address</label>
<input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
</div>
<div class="mb-3 position-relative">
<label for="password" class="form-label">Password</label>
<input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
<i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
</div>
<div class="mb-3">
<label for="role" class="form-label">Role</label>
<select class="form-control" id="role" name="role" required>
<option value="">Select Role</option>
<option value="admin">Admin</option>
<option value="staff">Staff</option>
</select>
</div>
<div class="d-grid"><button type="submit" class="btn btn-neon">Sign Up</button></div>
</form>

<p class="mt-3 text-center">Already have an account? <a href="login.php" class="text-info">Login here</a></p>
</div></div></div></div>
</section>

<footer class="text-center">
<p>© <?=date('Y');?> Twiger Event Planners — Inventory System</p>
</footer>

<script>
function togglePassword(){
const input=document.getElementById('password');
const icon=document.querySelector('.toggle-password');
if(input.type==='password'){input.type='text';icon.classList.replace('fa-eye','fa-eye-slash');}
else{input.type='password';icon.classList.replace('fa-eye-slash','fa-eye');}}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
