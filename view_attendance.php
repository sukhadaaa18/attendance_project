<?php
include 'db_connect.php';
$date = date("Y-m-d");
$res = mysqli_query($conn,
"SELECT a.attendance_date,a.status,s.roll,u.full_name 
 FROM attendance a 
 JOIN students s ON a.student_id=s.id 
 JOIN users u ON s.user_id=u.id
 WHERE a.attendance_date='$date'");
?>
<html><body>
<h2>Attendance for <?= $date ?></h2>
<table border="1">
<tr><th>Roll</th><th>Name</th><th>Status</th></tr>
<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $r['roll'] ?></td>
<td><?= $r['full_name'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php } ?>
</table>
</body></html>