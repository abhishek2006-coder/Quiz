<?php

include 'config.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $res = $conn->query("SELECT * FROM students WHERE name='$name' AND password='$password'");
    if($res->num_rows == 0){ die("Invalid login"); }
    $student = $res->fetch_assoc();
    $_SESSION['student_id'] = $student['id'];
}
if(!isset($_SESSION['student_id'])){
    header("Location: index.html");
    exit;
}
?>
<h2>Select Quiz Timer (1–10 minutes)</h2>
<form method="GET" action="quiz.php">
Minutes: <input type="number" name="timer" min="1" max="10" value="5" required>
<button type="submit">Start Quiz</button>
</form>
<a href="index.html">back</a>