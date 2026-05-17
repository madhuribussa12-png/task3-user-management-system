<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); }
include 'db.php';
$result=mysqli_query($conn,"SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
<h1>Welcome <?php echo $_SESSION['user']; ?></h1>
<a class="btn" href="logout.php">Logout</a>
<a class="btn" href="add.php">Add User</a>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>