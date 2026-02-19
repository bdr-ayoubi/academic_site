<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $file_id = mysqli_real_escape_string($conn, $_GET['id']);
    $prof_id = $_SESSION['user_id'];

    // جلب معلومات الملف والتأكد أن المادة تابعة للأستاذ
    $sql = "SELECT m.*, c.professor_id FROM materials m 
            JOIN courses c ON m.course_id = c.id 
            WHERE m.id = '$file_id' AND c.professor_id = '$prof_id'";
    
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $file = mysqli_fetch_assoc($result);
        $file_path = $file['file_path'];
        
        // حذف الملف من السيرفر
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // حذف السجل من قاعدة البيانات
        mysqli_query($conn, "DELETE FROM materials WHERE id = '$file_id'");
    }
    
    // العودة للصفحة السابقة (نحتاج لمعرفة course_id للعودة الصحيحة، يمكن تمريره عبر GET أو Session)
    // للتبسيط سنعود للوحة التحكم أو يمكن تعديل الرابط في الصفحة السابقة ليرسل course_id
    header("Location: upload_material.php?course_id=" . $file['course_id']);
}
?>