<?php
session_start();
require 'db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) $error = "Email and password are required.";
    else {
        $stmt = $conn->prepare("SELECT id,name,email,password,role FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();

        if(!$user || !password_verify($password,$user['password'])){
            $error = "Invalid email or password.";
        } else {
            $_SESSION['user_id']=$user['id'];
            $_SESSION['user_name']=$user['name'];
            $_SESSION['user_role']=$user['role'];
            $_SESSION['is_authenticated']=true;
            session_regenerate_id(true);
            header('Location: dashboard.php'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Twiger Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#0f0f0f,#1a1a1a);color:#eee;font-family:'Segoe UI',sans-serif;}
.navbar{background-color:rgba(15,15,15,0.85);box-shadow:0 0 10px #00ffe7;border-bottom:1px solid #00ffe7;}
.navbar-brand{color:#00ffe7 !important;font-weight:bold;font-size:1.5rem;text-shadow:0 0 5px #00ffe7;}
.login-card{background-color:rgba(0,0,0,0.7);border-radius:16px;padding:40px;box-shadow:0 0 20px rgba(0,255,231,0.2);}
.form-control{background-color:rgba(255,255,255,0.05);border:1px solid #00ffe7;color:#eee;}
.form-control::placeholder{color:#aaa;}
.form-control:focus{border-color:#00ffe7;box-shadow:0 0 10px #00ffe7;}
.btn-neon{background-color:#00ffe7;color:#000;font-weight:bold;border:none;box-shadow:0 0 10px #00ffe7;}
.btn-neon:hover{background-color:#00e0d0;color:#000;}
.toggle-password{cursor:pointer;position:absolute;right:16px;top:38px;color:#00ffe7;}
.alert{background-color: rgba(255, 0, 0, 0.1); border-left: 5px solid red; color: #ff6666;}
footer{background:#0b0f19;color:#9fb2a8;padding:20px 0;text-shadow:0 0 5px #00ffe7;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <span class="navbar-brand"><i class="fa-solid fa-hippo me-2"></i>Twiger</span>
  <div class="ms-auto">
    <a href="signup.php" class="btn btn-sm btn-outline-light">Register</a>
  </div>
</nav>

<section class="py-5">
<div class="container"><div class="row justify-content-center"><div class="col-md-6">
<div class="login-card">
<h3 class="text-center mb-4">🔐 Login</h3>
<?php if($error):?><div class="alert alert-danger"><?=$error;?></div><?php endif;?>
<form method="POST">
<div class="mb-3">
<label for="email" class="form-label">Email address</label>
<input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
</div>
<div class="mb-3 position-relative">
<label for="password" class="form-label">Password</label>
<input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
<i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
</div>
<div class="d-grid">
<button type="submit" class="btn btn-neon">Login</button>
</div>
</form>
<p class="mt-3 text-center">Don't have an account? <a href="signup.php" class="text-info">Register here</a></p>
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
