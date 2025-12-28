<?php
session_start();
$conn = new 
mysqli("localhost", "root", " ", "quiz_db");
if($conn->connect_error){ 
    die("db error");
 }

?>