<?php
session_start();
include("../Connection/Connection.php");

$userId = $_SESSION['uid'];
$lessonId = $_POST['lesson_id'];
$position = $_POST['position'];
$duration = $_POST['duration'];
$completed = $_POST['completed'];

$check = "SELECT * FROM tbl_lesson_progress WHERE user_id='$userId' AND lesson_id='$lessonId'";
$res = $Con->query($check);

if($res->num_rows == 0){
    $ins = "INSERT INTO tbl_lesson_progress(user_id, lesson_id, view_date, view_duration, last_position, completed)
            VALUES('$userId', '$lessonId', NOW(), '$duration', '$position', '$completed')";
    $Con->query($ins);
    echo "Inserted";
} else {
    $upd = "UPDATE tbl_lesson_progress 
            SET last_position='$position', view_duration='$duration', completed='$completed', view_date=NOW()
            WHERE user_id='$userId' AND lesson_id='$lessonId'";
    $Con->query($upd);
    echo "Updated";
}
?>
