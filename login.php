<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,
      "SELECT * FROM users WHERE email='$email' AND password='$password'");

    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Invalid Login";
    }
}
?>
<html>
<body>
<h2>Login</h2>
<form method="POST">
Email: <input type="email" name="email"><br>
Password: <input type="password" name="password"><br>
<button type="submit">Login</button>
</form>
<?php if(isset($msg)) echo $msg; ?>
</body>
</html>