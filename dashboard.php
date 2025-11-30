<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$host="localhost"; $user="root"; $pass=""; $dbname="school_system";
$conn=mysqli_connect($host,$user,$pass,$dbname);
if(!$conn){ die("Database connection failed: ".mysqli_connect_error()); }

function sanitize($data){ return htmlspecialchars(trim($data)); }

/* Logout */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}

/* Delete user */
if(isset($_GET['delete'])){
    $id=intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM student_data WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

/* Update user */
if(isset($_POST['update'])){
    $id=intval($_POST['id']);
    $username=sanitize($_POST['username']);
    $email=sanitize($_POST['email']);
    $student_number=sanitize($_POST['student_number']);
    $stmt=mysqli_prepare($conn,"UPDATE student_data SET username=?,email=?,student_number=? WHERE id=?");
    mysqli_stmt_bind_param($stmt,"sssi",$username,$email,$student_number,$id);
    mysqli_stmt_execute($stmt);
    $update_msg="Updated!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:#f0f4f8;margin:0;padding:30px;}
.container{max-width:900px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
h2,h3{color:#333;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:12px;border:1px solid #ddd;text-align:left;}
th{background:#4CAF50;color:white;}
a{color:#2196F3;text-decoration:none;}
a:hover{color:#0b7dda;}
button{padding:8px 12px;background:#4CAF50;color:white;border:none;border-radius:6px;cursor:pointer;transition:0.3s;}
button:hover{background:#45a049;}
form input{padding:8px;margin:5px 0;width:90%;border:1px solid #ccc;border-radius:6px;}
p{color:green;}
.logout{float:right;font-weight:600;color:red;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<a href="?logout" class="logout">Logout</a>

<h3>Users</h3>
<table>
<tr><th>ID</th><th>Username</th><th>Email</th><th>Student Number</th><th>Actions</th></tr>
<?php
$result=mysqli_query($conn,"SELECT * FROM student_data");
while($row=mysqli_fetch_assoc($result)):
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['student_number'] ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>">Edit</a> | 
<a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php
if(isset($_GET['edit'])):
    $edit_id=intval($_GET['edit']);
    $edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM student_data WHERE id=$edit_id"));
?>
<h3>Edit User</h3>
<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?>">
<input type="text" name="username" value="<?= $edit['username'] ?>" placeholder="Username">
<input type="email" name="email" value="<?= $edit['email'] ?>" placeholder="Email">
<input type="text" name="student_number" value="<?= $edit['student_number'] ?>" placeholder="Student Number">
<button name="update">Update</button>
</form>
<p><?php echo $update_msg ?? "" ?></p>
<?php endif; ?>
</div>
</body>
</html>
