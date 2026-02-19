<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['course_id'])) {
    $grade_id = mysqli_real_escape_string($conn, $_GET['id']);
    $course_id = mysqli_real_escape_string($conn, $_GET['course_id']);
    $prof_id = $_SESSION['user_id'];

    // التأكد أن العلامة تابعة لمادة يدرسها هذا الأستاذ
    $sql = "SELECT g.* FROM grades g 
            JOIN courses c ON g.course_id = c.id 
            WHERE g.id = '$grade_id' AND c.id = '$course_id' AND c.professor_id = '$prof_id'";
    
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "DELETE FROM grades WHERE id = '$grade_id'");
    }
    
    header("Location: add_grade.php?course_id=" . $course_id);
}
?>