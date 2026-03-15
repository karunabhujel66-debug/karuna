<?php
session_start();
include "db.php";

$date = date("Y-m-d");

$total_students = $conn->query("SELECT * FROM users WHERE role='student'")->num_rows;

$present = $conn->query("SELECT * FROM attendance WHERE date='$date' AND status='Present'")->num_rows;

$absent = $conn->query("SELECT * FROM attendance WHERE date='$date' AND status='Absent'")->num_rows;
?>

<html>

<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="title">Admin Dashboard</h1>

<div class="cards">

<div class="card">
<h3>Total Students</h3>
<p><?php echo $total_students; ?></p>
</div>

<div class="card">
<h3>Present Today</h3>
<p><?php echo $present; ?></p>
</div>

<div class="card">
<h3>Absent Today</h3>
<p><?php echo $absent; ?></p>
</div>

</div>

<div class="nav">
<a href="mark_attendance.php">Mark Attendance</a>
<a href="view_attendance.php">Attendance By Date</a>
<a href="logout.php">Logout</a>
</div>

<h2 text align="center">Student List</h2>

<form method="GET">
<input type="text" name="search" placeholder="Search Student">
<button>Search</button>
</form>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>

<?php

if(isset($_GET['search'])){

$search=$_GET['search'];

$sql="SELECT * FROM users 
WHERE role='student' AND name LIKE '%$search%'";

}else{

$sql="SELECT * FROM users WHERE role='student'";

}

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>