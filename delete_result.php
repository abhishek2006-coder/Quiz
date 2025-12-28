<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("DELETE FROM results WHERE id = $id");

    header("Location: results.php");
    exit();
}
?>