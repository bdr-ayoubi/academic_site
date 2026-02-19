<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}
$student_id = $_SESSION['user_id'];

// تسجيل في مادة (اختياري للتبسيط سنعرض كل المواد)
if (isset($_POST['enroll'])) {
    $cid = $_POST['course_id'];
    mysqli_query($conn, "INSERT INTO enrollments (student_id, course_id) VALUES ('$student_id', '$cid')");
}

// جلب المواد المسجلة
$enrolled_courses = mysqli_query($conn, "SELECT c.* FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.student_id = '$student_id'");
// جلب كل المواد للتسجيل
$all_courses = mysqli_query($conn, "SELECT * FROM courses");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة الطالب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
     <?php if(isset($_GET['status']) && $_GET['status'] == 'unenrolled'): ?>
        <div class="alert alert-success text-center m-0 rounded-0">
            تم الانسحاب من المادة بنجاح.
        </div>
    <?php endif; ?>
    
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand">أهلاً بك يا طالب <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm">خروج</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
<!-- استبدل قسم "موادي المسجلة" في ملف student_dashboard.php بهذا الكود -->
<div class="col-md-6">
    <div class="card mb-4">
        <div class="card-header bg-info text-white">موادي المسجلة</div>
        <ul class="list-group list-group-flush">
            <?php 
            // التحقق من وجود مواد مسجلة
            if (mysqli_num_rows($enrolled_courses) > 0): 
                while($row = mysqli_fetch_assoc($enrolled_courses)): 
            ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?php echo $row['title']; ?></strong>
                        <br>
                        <small class="text-muted"><?php echo $row['category']; ?></small>
                    </div>
                    <div>
                        <a href="view_materials.php?course_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">ملفات</a>
                        <a href="view_grades.php?course_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">علامات</a>
                        <!-- زر الانسحاب الجديد -->
                        <a href="unenroll_course.php?course_id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('هل أنت متأكد من رغبتك في الانسحاب من هذه المادة؟ سيتم حذف سجلك والعلامات المرتبطة بها.');" 
                           class="btn btn-sm btn-danger">انسحاب</a>
                    </div>
                </li>
            <?php 
                endwhile; 
            else: 
            ?>
                <li class="list-group-item text-center text-muted">لا توجد مواد مسجلة حالياً</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-secondary text-white">تسجيل في مواد جديدة</div>
                    <div class="card-body">
                        <form method="POST">
                            <select name="course_id" class="form-control mb-2">
                                <?php while($c = mysqli_fetch_assoc($all_courses)): ?>
                                    <option value="<?php echo $c['id']; ?>"><?php echo $c['title']; ?> (<?php echo $c['category']; ?>)</option>
                                <?php endwhile; ?>
                            </select>
                            <button type="submit" name="enroll" class="btn btn-secondary w-100">تسجيل في المادة</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body></html>
