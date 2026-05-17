<?php
include 'db.php';
if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
mysqli_query($conn,"INSERT INTO users(name,email) VALUES('$name','$email')");
header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<form method="POST" class="card">
<h2>Add User</h2>
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<button name="submit">Add User</button>
</form>
</div>
</body>
</html>