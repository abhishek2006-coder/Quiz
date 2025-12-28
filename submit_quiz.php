<?php
include 'config.php';
$student_id = $_SESSION['student_id'];
$questions = $conn->query("SELECT * FROM questions");

// Determine attempt number
$res = $conn->query("SELECT MAX(attempt_no) as last_attempt FROM results WHERE student_id=$student_id");
$row = $res->fetch_assoc();
$attempt_no = $row['last_attempt'] ? $row['last_attempt'] + 1 : 1;

$marks = 0;
while($q = $questions->fetch_assoc()){
    $qid = (int)$q['id'];
    $selected = (int)$_POST['q'.$qid] ?? 0; // 0 if not selected
    $conn->query("INSERT INTO answers (student_id, question_id, selected_option, attempt_no)
                  VALUES ($student_id,$qid,$selected,$attempt_no)");
    if($selected == $q['correct_option']){ $marks++; }
}

// Insert result
$conn->query("INSERT INTO results (student_id, marks, attempt_no, submitted_at)
              VALUES ($student_id, $marks, $attempt_no, NOW())");

header("Location: result.php");
exit();
?>