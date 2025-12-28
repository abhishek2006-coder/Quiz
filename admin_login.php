<?php
include 'config.php';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $res = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if($res->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
    } else { echo "Invalid credentials"; }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title>
<link rel="stylesheet" href="style.css"></head>
<body justify-content: center;
align-items: center;
background-color: #f8f8f8;>
 <div class="container">
<h2>Admin Login</h2>
<form method="POST">
Username: <input type="text" name="username" required><br><br>
Password: <input type="password" name="password" required><br><br>
<button type="submit" name="login">Login</button>
<a href="index.html">Cancel</a>
</form>

</div>
</body>
</html>