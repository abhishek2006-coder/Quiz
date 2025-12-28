<?php
include 'config.php';
$student_id = $_SESSION['student_id'];
$res = $conn->query("SELECT marks, attempt_no FROM results WHERE student_id=$student_id ORDER BY submitted_at DESC LIMIT 1");
$row = $res->fetch_assoc();
echo "<h2>Your Marks (Attempt ".$row['attempt_no']."): ".$row['marks']."</h2>";
echo "<a href='index.html'>Logout</a>";
?>