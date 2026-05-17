<?php
include 'db.php';
$id=$_GET['id'];
$data=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$row=mysqli_fetch_assoc($data);
if(isset($_POST['update'])){
$name=$_POST['name'];
$email=$_POST['email'];
mysqli_query($conn,"UPDATE users SET name='$name',email='$email' WHERE id=$id");
header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<form method="POST" class="card">
<h2>Edit User</h2>
<input type="text" name="name" value="<?php echo $row['name']; ?>">
<input type="email" name="email" value="<?php echo $row['email']; ?>">
<button name="update">Update</button>
</form>
</div>
</body>
</html>