<?php
include 'config.php';
$result = $conn->query("SELECT * FROM questions");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
    <h2>Manage Questions</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Correct</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['question_text'] ?></td>
            <td>Option <?= $row['correct_option'] ?></td>
            <td>
                <a class="btn btn-danger"
                   href="delete_question.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Delete this question?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
     <a href="admin_dashboard.php">back</a>
</div>

</body>
</html>