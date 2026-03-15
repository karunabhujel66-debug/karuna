<?php
session_start();
include "db.php";

$id = $_SESSION['id'];
?>

<html>

<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">

<h2 >Welcome <?php echo $_SESSION['user']; ?></h2>

<a class="logout" href="logout.php">Logout</a>

</div>

<h3 text align="center">Your Attendance</h3>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php

$sql="SELECT * FROM attendance WHERE student_id='$id'";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

?>

<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>