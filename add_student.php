<?php
include 'config.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $password =($_POST['password']);

    $conn->query("INSERT INTO students (name, password)
                  VALUES ('$name','$password')");

    echo "Student added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-box student">
    <h3>Add Student</h3>

    <form method="post">
        Name:
        <input type="text" name="name" required>

        Password:
        <input type="password" name="password" required>

        <button name="add">Add Student</button>
    </form>
    <a href="index.html">Back</a>
</div>

</body>
</html>