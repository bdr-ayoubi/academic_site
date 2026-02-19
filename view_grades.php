<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') header("Location: index.php");
$course_id = $_GET['course_id'];
$student_id = $_SESSION['user_id'];
$grades = mysqli_query($conn, "SELECT * FROM grades WHERE course_id = '$course_id' AND student_id = '$student_id'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>علاماتي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a href="student_dashboard.php" class="btn btn-secondary mb-3">عودة</a>
    <h3>كشف العلامات</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>نوع التقييم</th>
                <th>العلامة</th>
            </tr>
        </thead>
        <tbody>
            <?php while($g = mysqli_fetch_assoc($grades)): ?>
            <tr>
                <td><?php echo $g['exam_type']; ?></td>
                <td><?php echo $g['grade_value']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>