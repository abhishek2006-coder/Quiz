<?php

include 'config.php';
if(!isset($_SESSION['student_id'])){ header("Location: index.html"); exit; }

$student_id = $_SESSION['student_id'];
$timer_minutes = isset($_GET['timer']) ? intval($_GET['timer']) : 5;
if($timer_minutes < 1) $timer_minutes = 1;
if($timer_minutes > 10) $timer_minutes = 10;

$questions = $conn->query("SELECT * FROM questions");
?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>
<link rel="stylesheet" href="style1.css">
<script>
let time = <?= $timer_minutes ?> * 60;
let submitted = false;

let timer = setInterval(() => {

    let min = Math.floor(time / 60);
    let sec = time % 60;

    document.getElementById("timer").innerHTML =
        min + ":" + (sec < 10 ? "0" : "") + sec;

    if (time <= 0) {
        clearInterval(timer);   // FIXED
        if (!submitted) {
            submitted = true;
            document.getElementById('quizForm').submit();
        }
        return; // STOP further execution
    }

    time--; // MOVED HERE

}, 1000);
</script>
</head>
<bodyjustify-content: center;
align-items: center;
background-color: #f8f8f8;>
<h2>Quiz Timer: <span id="timer"></span></h2>
<form method="POST" action="submit_quiz.php" id="quizForm">
<?php while($q = $questions->fetch_assoc()){ ?>
<p><?= $q['id'] ?>. <?= $q['question_text'] ?></p>
<input type="radio" name="q<?= $q['id'] ?>" value="1" value="A"> <?= $q['option1'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="2"> <?= $q['option2'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="3"> <?= $q['option3'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="4"> <?= $q['option4'] ?><br><br>
<?php } ?>
<button type="submit">Submit Quiz</button>

<br>
<br>
<a href="index.html">Cancel</a>
</form>
</body>
</html>