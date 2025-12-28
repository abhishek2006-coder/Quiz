<?php
include 'config.php';
if(!isset($_SESSION['student_id'])){ header("Location: index.html"); exit; }

$student_id = $_SESSION['student_id'];
$timer_minutes = isset($_GET['timer']) ? intval($_GET['timer']) : 5;
if($timer_minutes < 1) $timer_minutes = 1;
if($timer_minutes > 10) $timer_minutes = 10;

$questions = $conn->query("SELECT * FROM questions");
$qno = 1; // ⭐ QUESTION NUMBER FIX
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>
<link rel="stylesheet" href="style1.css">
</head>

<body style="display:flex; justify-content:center; background-color:#f8f8f8;">
<div class="quiz-box">

<h2>Quiz Timer: <span id="timer"></span></h2>
<form method="POST" action="submit_quiz.php" id="quizForm">
<?php while($q = $questions->fetch_assoc()){ ?>
<p><?= $qno ?>.</br> <?= $q['question_text'] ?></p>
<input type="radio" name="q<?= $q['id'] ?>" value="1"> <?= $q['option1'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="2"> <?= $q['option2'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="3"> <?= $q['option3'] ?><br>
<input type="radio" name="q<?= $q['id'] ?>" value="4"> <?= $q['option4'] ?><br><br>
<?php $qno++;}?>
<button type="submit">Submit Quiz</button>

<br>
<br>
<a href="quiz_start.php">change timer</a>

<br>
<br>
<a href="index.html">home</a>
</form>
</div>

<script>
let time = <?= $timer_minutes ?> * 60;
let submitted = false;

const timerSpan = document.getElementById("timer");
const form = document.getElementById("quizForm");

function updateTimer() {
    let min = Math.floor(time / 60);
    let sec = time % 60;
    timerSpan.innerHTML = min + ":" + (sec < 10 ? "0" : "") + sec;
}

updateTimer(); // show immediately

let timer = setInterval(function () {
    if (time <= 0) {
        clearInterval(timer);
        if (!submitted) {
            submitted = true;
            form.submit();   // AUTO SUBMIT
        }
        return;
    }
    time--;
    updateTimer();
}, 1000);
</script>

</body>
</html>