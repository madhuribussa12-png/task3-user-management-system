<?php
session_start();
include 'db.php';
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];
$result=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user=mysqli_fetch_assoc($result);
if($user && password_verify($password,$user['password'])){
$_SESSION['user']=$user['name'];
header("Location: dashboard.php");
}else{
echo "<script>alert('Invalid Credentials')</script>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<form method="POST" class="card">
<h2>Login</h2>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>
</body>
</html>