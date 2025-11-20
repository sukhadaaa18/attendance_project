<?php
include 'db_connect.php';
session_start();
$date = date("Y-m-d");

$students = mysqli_query($conn,
"SELECT s.id,s.roll,u.full_name FROM students s JOIN users u ON s.user_id=u.id");

if($_SERVER['REQUEST_METHOD']=='POST'){
  foreach($_POST['status'] as $sid=>$st){
    mysqli_query($conn,
"INSERT INTO attendance(student_id,attendance_date,status,recorded_by)
 VALUES($sid,'$date','$st',".$_SESSION['user_id'].")
 ON DUPLICATE KEY UPDATE status='$st'");
  }
  echo "Attendance saved";
}
?>
<html><body>
<h2>Mark Attendance (<?php echo $date; ?>)</h2>
<form method="POST">
<table border="1">
<tr><th>Roll</th><th>Name</th><th>Status</th></tr>
<?php while($r=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?= $r['roll'] ?></td>
<td><?= $r['full_name'] ?></td>
<td>
<select name="status[<?= $r['id'] ?>]">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</td>
</tr>
<?php } ?>
</table>
<button type="submit">Save</button>
</form>
</body></html>