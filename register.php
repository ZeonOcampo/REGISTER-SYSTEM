<?php
session_start();
$host="localhost"; $user="root"; $pass=""; $dbname="school_system";
$conn=mysqli_connect($host,$user,$pass,$dbname);
if(!$conn){ die("Database connection failed: ".mysqli_connect_error()); }

function sanitize($data){ return htmlspecialchars(trim($data)); }

if(isset($_POST['register'])){
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $student_number = sanitize($_POST['student_number']);
    $password = $_POST['password'];

    $errors = [];
    if(strlen($username)<3) $errors[]="Username must be at least 3 characters.";
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]="Invalid email.";
    if(empty($student_number)) $errors[]="Student number is required.";
    if(strlen($password)<6) $errors[]="Password must be at least 6 characters.";

    if(empty($errors)){
        // Check duplicates
        $stmt=mysqli_prepare($conn,"SELECT id FROM student_data WHERE username=? OR email=? OR student_number=?");
        mysqli_stmt_bind_param($stmt,"sss",$username,$email,$student_number);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt)>0){
            $register_msg="Username, email, or student number already exists.";
        } else {
            $hashed_pass = password_hash($password,PASSWORD_DEFAULT);
            $stmt=mysqli_prepare($conn,"INSERT INTO student_data (username,email,student_number,password) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"ssss",$username,$email,$student_number,$hashed_pass);
            $register_msg = mysqli_stmt_execute($stmt) ? "Successfully registered! <a href='login.php'>Login here</a>" : "Registration failed.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $register_msg = implode("<br>",$errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Student System</title>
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
<h2>Register</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="student_number" placeholder="Student Number" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
<p><?php echo $register_msg ?? "" ?></p>
<a href="login.php">Already have an account? Login</a>
</div>
</body>
</html>
