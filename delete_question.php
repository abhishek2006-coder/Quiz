<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // safety

    $conn->query("DELETE FROM questions WHERE id = $id");

    header("Location: manage_questions.php");
    exit();
}
?>