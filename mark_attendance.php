<?php
include "db.php";



if(isset($_POST['submit'])){

$student = $_POST['student'];
$status = $_POST['status'];
$date = $_POST['date'];

$check = $conn->query("SELECT * FROM attendance 
WHERE student_id='$student' AND date='$date'");

if($check->num_rows > 0){

$msg="Attendance already marked for this date";

}else{

$sql="INSERT INTO attendance(student_id,date,status)
VALUES('$student','$date','$status')";

$conn->query($sql);

$msg="Attendance marked successfully";

}

}
?>
<div class="center-box">

<div class="container">
    <link rel="stylesheet" href="style.css">

<h2 class="form-title">Mark Attendance</h2>

<form method="POST">

<label>Select Student</label>
<select name="student">

<?php

$result=$conn->query("SELECT * FROM users WHERE role='student'");

while($row=$result->fetch_assoc()){

echo "<option value='".$row['id']."'>".$row['name']."</option>";

}

?>

</select>


<label>Select Date</label>
<input type="date" name="date">

<label>Status</label>
<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

<button name="submit">Submit</button>

</form>

<?php
if(isset($msg)){
echo "<p class='success'>$msg</p>";
}
?>

</div>

</div>