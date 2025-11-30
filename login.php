<?php
session_start();
$host="localhost"; $user="root"; $pass=""; $dbname="school_system";
$conn=mysqli_connect($host,$user,$pass,$dbname);
if(!$conn){ die("Database connection failed: ".mysqli_connect_error()); }

function sanitize($data){ return htmlspecialchars(trim($data)); }

if(isset($_POST['login'])){
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if(empty($username)||empty($password)){ $login_msg="Fill all fields!"; }
    else{
        $stmt=mysqli_prepare($conn,"SELECT id,password FROM student_data WHERE username=?");
        mysqli_stmt_bind_param($stmt,"s",$username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt,$id,$hashed_pass);
        mysqli_stmt_fetch($stmt);
        if($hashed_pass && password_verify($password,$hashed_pass)){
            $_SESSION['user_id']=$id;
            $_SESSION['username']=$username;
            session_regenerate_id(true);
            header("Location: dashboard.php");
            exit();
        }else{ $login_msg="Incorrect username or password"; }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student System Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:#f0f4f8;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
.container{background:white;padding:40px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);width:350px;}
h2{text-align:center;margin-bottom:25px;color:#333;}
input{width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:6px;}
button{width:100%;padding:12px;background:#4CAF50;color:white;border:none;border-radius:6px;font-weight:600;cursor:pointer;transition:0.3s;}
button:hover{background:#45a049;}
p{color:red;text-align:center;margin-top:10px;}
a{display:block;text-align:center;margin-top:15px;color:#555;text-decoration:none;font-size:14px;}
a:hover{color:#000;}
</style>
</head>
<body>
<div class="container">
<h2>Login</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button name="login">Login</button>
</form>
<p><?php echo $login_msg ?? "" ?></p>
<a href="register.php">Don't have an account? Register</a>
</div>
</body>
</html>
