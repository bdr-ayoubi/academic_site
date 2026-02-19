<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') header("Location: index.php");
$course_id = $_GET['course_id'];
$materials = mysqli_query($conn, "SELECT * FROM materials WHERE course_id = '$course_id'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ملفات المادة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a href="student_dashboard.php" class="btn btn-secondary mb-3">عودة</a>
    <h3>ملفات المادة</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>اسم الملف</th>
                <th>تاريخ الرفع</th>
                <th>تحميل</th>
            </tr>
        </thead>
        <tbody>
            <?php while($file = mysqli_fetch_assoc($materials)): ?>
            <tr>
                <td><?php echo $file['file_name']; ?></td>
                <td><?php echo $file['upload_date']; ?></td>
                <td><a href="<?php echo $file['file_path']; ?>" class="btn btn-sm btn-success" download>تحميل</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>