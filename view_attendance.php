<?php
include "db.php";
?>

<html>

<head>
<title>Attendance By Date</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2 class="title">Attendance By Date</h2>

<form method="GET">

<input type="date" name="date">
<button>View</button>

</form>

<table>

<tr>
<th>Student</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php

if(isset($_GET['date'])){

$date=$_GET['date'];

$sql="SELECT users.name,attendance.date,attendance.status
FROM attendance
JOIN users ON users.id=attendance.student_id
WHERE attendance.date='$date'";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>

</tr>

<?php }

}

?>

</table>

<br>

<a href="admin_dashboard.php">Back</a>

</body>
</html>