<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>
<html><body>
<h2>Welcome: <?php echo $_SESSION['full_name']; ?></h2>
<?php if($_SESSION['role']=='teacher') echo "<a href='mark_attendance.php'>Mark Attendance</a> | "; ?>
<a href="students.php">Students</a> |
<a href="view_attendance.php">View Attendance</a> |
<a href="logout.php">Logout</a>
</body></html>