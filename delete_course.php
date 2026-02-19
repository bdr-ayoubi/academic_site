<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $course_id = mysqli_real_escape_string($conn, $_GET['id']);
    $prof_id = $_SESSION['user_id'];

    // التأكد أن المادة تابعة لهذا الأستاذ قبل الحذف
    $check = mysqli_query($conn, "SELECT * FROM courses WHERE id = '$course_id' AND professor_id = '$prof_id'");
    
    if (mysqli_num_rows($check) > 0) {
        // الحذف (بسبب ON DELETE CASCADE في قاعدة البيانات سيتم حذف الملفات والعلامات تلقائياً)
        mysqli_query($conn, "DELETE FROM courses WHERE id = '$course_id'");
        header("Location: professor_dashboard.php?msg=deleted");
    } else {
        echo "غير مصرح لك بحذف هذه المادة";
    }
}
?>