<?php
include 'db.php';

// 1. التأكد من أن المستخدم طالب ومسجل دخول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

// 2. التحقق من وجود رقم المادة
if (isset($_GET['course_id'])) {
    $course_id = mysqli_real_escape_string($conn, $_GET['course_id']);
    $student_id = $_SESSION['user_id'];

    // 3. التحقق من أن الطالب مسجل فعلياً في هذه المادة قبل الحذف (أمان)
    $check = mysqli_query($conn, "SELECT * FROM enrollments WHERE student_id = '$student_id' AND course_id = '$course_id'");
    
    if (mysqli_num_rows($check) > 0) {
        // تنفيذ الحذف
        mysqli_query($conn, "DELETE FROM enrollments WHERE student_id = '$student_id' AND course_id = '$course_id'");
        
        // إعادة التوجيه للوحة التحكم مع رسالة نجاح
        header("Location: student_dashboard.php?status=unenrolled");
    } else {
        echo "<script>alert('خطأ: أنت غير مسجل في هذه المادة.'); window.location.href='student_dashboard.php';</script>";
    }
} else {
    header("Location: student_dashboard.php");
}
?>