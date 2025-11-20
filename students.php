<?php
include 'db_connect.php';
$res = mysqli_query($conn,
"SELECT s.roll,u.full_name,u.email,s.class FROM students s JOIN users u ON s.user_id=u.id");
?>
<html><body>
<h2>Students</h2>
<table border="1">
<tr><th>Roll</th><th>Name</th><th>Email</th><th>Class</th></tr>
<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $r['roll'] ?></td>
<td><?= $r['full_name'] ?></td>
<td><?= $r['email'] ?></td>
<td><?= $r['class'] ?></td>
</tr>
<?php } ?>
</table>
</body></html>