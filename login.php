<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

if(empty($email)||empty($password)){
$error="All fields required";
}else{

$sql="SELECT * FROM users WHERE email='$email' AND password='$password'";
$result=$conn->query($sql);

if($result->num_rows>0){

$row=$result->fetch_assoc();

$_SESSION['user']=$row['name'];
$_SESSION['role']=$row['role'];
$_SESSION['id']=$row['id'];

if($row['role']=="admin"){
header("location:admin_dashboard.php");
}else{
header("location:student_dashboard.php");
}

}else{
$error="Invalid Login";
}

}

}
?>

<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2 class="form-title">Student Attendance System</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email"><br>
<input type="password" name="password" placeholder="Password"><br>

<button name="login">Login</button>

</form>

<a href="register.php">Create Account</a>

<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>

</div>

</body>
</html>