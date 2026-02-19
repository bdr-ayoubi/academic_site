<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') header("Location: index.php");

$course_id = $_GET['course_id'];
$msg = "";

// جلب الطلاب المسجلين في هذه المادة (للتبسيط سنجلب كل الطلاب، في المشروع الحقيقي نستخدم جدول enrollments)
$students = mysqli_query($conn, "SELECT * FROM users WHERE role = 'student'");

if (isset($_POST['add_grade'])) {
    $student_id = $_POST['student_id'];
    $grade = $_POST['grade'];
    $type = $_POST['exam_type'];
    
    // التحقق إذا كانت العلامة موجودة لتحديثها بدلاً من الإضافة
    $check = mysqli_query($conn, "SELECT * FROM grades WHERE student_id='$student_id' AND course_id='$course_id' AND exam_type='$type'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE grades SET grade_value='$grade' WHERE student_id='$student_id' AND course_id='$course_id' AND exam_type='$type'");
    } else {
        mysqli_query($conn, "INSERT INTO grades (student_id, course_id, grade_value, exam_type) VALUES ('$student_id', '$course_id', '$grade', '$type')");
    }
    $msg = "تم حفظ العلامة";
}

$students = mysqli_query($conn, "SELECT * FROM users WHERE role = 'student'");
// جلب العلامات الموجودة حالياً
$existing_grades = mysqli_query($conn, "SELECT g.*, u.name as student_name FROM grades g 
                                        JOIN users u ON g.student_id = u.id 
                                        WHERE g.course_id = '$course_id'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة علامات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a href="professor_dashboard.php" class="btn btn-secondary mb-3">عودة</a>
    <h3>إضافة علامات للمادة</h3>
    <?php if($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>
     <div class="card p-3 mb-4">
    <form method="POST" class="row g-3">
        <div class="col-md-4">
            <select name="student_id" class="form-control" required>
                <option value="">اختر الطالب</option>
                <?php while($s = mysqli_fetch_assoc($students)): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo $s['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="grade" class="form-control" placeholder="العلامة (من 100)" required>
        </div>
        <div class="col-md-3">
            <select name="exam_type" class="form-control">
                <option value="Final">امتحان نهائي</option>
                <option value="Midterm">امتحان نصفي</option>
                <option value="Project">مشروع</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_grade" class="btn btn-primary w-100">حفظ</button>
        </div>
    </form>
     </div>

     <h4>العلامات المسجلة</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>نوع التقييم</th>
                <th>العلامة</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while($g = mysqli_fetch_assoc($existing_grades)): ?>
            <tr>
                <td><?php echo $g['student_name']; ?></td>
                 <td><?php echo $g['exam_type']; ?></td>
                <td><?php echo $g['grade_value']; ?></td>
                <td>
                    <a href="delete_grade.php?id=<?php echo $g['id']; ?>&course_id=<?php echo $course_id; ?>" 
                       onclick="return confirm('حذف علامة هذا الطالب؟');" 
                       class="btn btn-sm btn-danger">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>