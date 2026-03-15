<?php
include "db.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirm=$_POST['confirm'];

if(empty($name)||empty($email)||empty($password)||empty($confirm)){
$error="All fields required";
}

elseif($password!=$confirm){
$error="Password does not match";
}

else{

$sql="INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','student')";

if($conn->query($sql)){
$success="Account created successfully";
}else{
$error="Error creating account";
}

}

}
?>

<div class="container">
    <link rel="stylesheet" href="style.css">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name"><br>

<input type="email" name="email" placeholder="Email"><br>

<input type="password" name="password" placeholder="Password"><br>

<input type="password" name="confirm" placeholder="Confirm Password"><br>

<button name="register">Register</button>

</form>

<a href="login.php">Back to Login</a>

<?php

if(isset($error)){
echo "<p class='error'>$error</p>";
}

if(isset($success)){
echo "<p class='success'>$success</p>";
}

?>

</div>