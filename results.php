<?php
include 'config.php';

$result = $conn->query("SELECT * FROM results");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
    <h2>Quiz Results</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Marks</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['marks'] ?></td>
            <td><?= $row['submitted_at'] ?></td>
            <td>
                <a class="btn btn-danger"
                   href="delete_result.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Delete this attempt?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="admin_dashboard.php">back</a>
</div>
<br>
<br>

</body>
</html>