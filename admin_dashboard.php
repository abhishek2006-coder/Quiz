<?php
include 'config.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

// Add question
if(isset($_POST['add'])){
    $q = $_POST['question'];
    $o1 = $_POST['option1'];
    $o2 = $_POST['option2'];
    $o3 = $_POST['option3'];
    $o4 = $_POST['option4'];
    $correct = $_POST['correct'];
    $conn->query("INSERT INTO questions (question_text, option1, option2, option3, option4, correct_option)
                  VALUES ('$q','$o1','$o2','$o3','$o4','$correct')");
    echo "Question added successfully";
}

// Show all results
$results = $conn->query("SELECT r.id, s.name, r.marks, r.attempt_no, r.submitted_at
                         FROM results r 
                         JOIN students s ON r.student_id=s.id 
                         ORDER BY r.submitted_at DESC");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style2.css">
</head>

<body>
<h2>Admin Dashboard</h2>

<h3>Add Question</h3>
<form method="POST">
Question: <input type="text" name="question" required><br>
Option 1: <input type="text" name="option1" required><br>
Option 2: <input type="text" name="option2" required><br>
Option 3: <input type="text" name="option3" required><br>
Option 4: <input type="text" name="option4" required><br>
Correct Option (1-4): <input type="number" name="correct" min="1" max="4" required><br>
<button type="submit" name="add">Add</button>
</form>
<br><a href="manage_questions.php">remove questions</a>

<h3>All Quiz Attempts</h3>
<table border="1">
<tr><th>Student</th><th>Marks</th><th>Attempt No</th><th>Submitted At</th></tr>
<?php while($row=$results->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['marks'] ?></td>
<td><?= $row['attempt_no'] ?></td>
<td><?= $row['submitted_at'] ?></td>
</tr>
<?php } ?>
</table>
<br>
<br>
<a href="results.php">delete data</a>
<br>
<br>
 <a href="index.html">Back</a>
</body>
</html>