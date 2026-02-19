<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') header("Location: index.php");

$course_id = $_GET['course_id'];
$msg = "";

// التحقق من ملكية المادة
$check_course = mysqli_query($conn, "SELECT * FROM courses WHERE id = '$course_id' AND professor_id = '".$_SESSION['user_id']."'");
if (mysqli_num_rows($check_course) == 0) die("غير مصرح لك");

if (isset($_POST['upload'])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES["file"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;
    
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "INSERT INTO materials (course_id, file_name, file_path) VALUES ('$course_id', '$file_name', '$target_file')");
        $msg = "تم رفع الملف بنجاح";
    } else {
        $msg = "حدث خطأ في الرفع";
    }
}
// جلب الملفات الحالية
$files = mysqli_query($conn, "SELECT * FROM materials WHERE course_id = '$course_id'");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رفع ملف</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a href="professor_dashboard.php" class="btn btn-secondary mb-3">عودة</a>
    <h3>رفع ملف لمادة</h3>
    <?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>
     <div class="card p-3 mb-4">
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" class="form-control mb-2" required>
        <button type="submit" name="upload" class="btn btn-success">رفع</button>
    </form>
     </div>

      <h4>الملفات المرفوعة</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>اسم الملف</th>
                <th>تاريخ الرفع</th>
                <th>تحميل</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while($file = mysqli_fetch_assoc($files)): ?>
                <tr>
                <td><?php echo $file['file_name']; ?></td>
                <td><?php echo $file['upload_date']; ?></td>
                <td><a href="<?php echo $file['file_path']; ?>" class="btn btn-sm btn-primary" download>تحميل</a></td>
                <td>
                    <a href="delete_material.php?id=<?php echo $file['id']; ?>" 
                       onclick="return confirm('هل تريد حذف هذا الملف نهائياً؟');" 
                       class="btn btn-sm btn-danger">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>