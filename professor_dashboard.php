<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: index.php");
    exit();
}
$prof_id = $_SESSION['user_id'];

// إضافة كورس جديد
if (isset($_POST['add_course'])) {
    $title = $_POST['course_title'];
    $cat = $_POST['category'];
    mysqli_query($conn, "INSERT INTO courses (title, professor_id, category) VALUES ('$title', '$prof_id', '$cat')");
}

// جلب كورسات الأستاذ
$courses = mysqli_query($conn, "SELECT * FROM courses WHERE professor_id = '$prof_id'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة الأستاذ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">أهلاً بك يا أستاذ <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm">خروج</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">إضافة مادة جديدة</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="text" name="course_title" class="form-control mb-2" placeholder="اسم المادة" required>
                            <select name="category" class="form-control mb-2">
                                <option value="programming">برمجة</option>
                                <option value="networks">شبكات</option>
                                <option value="ai">ذكاء اصطناعي</option>
                            </select>
                            <button type="submit" name="add_course" class="btn btn-primary w-100">إضافة</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <h3>موادي الدراسية</h3>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>اسم المادة</th>
                            <th>التخصص</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($courses)): ?>
                        <tr>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo $row['category']; ?></td>
                            <td>
                                <a href="upload_material.php?course_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">رفع ملفات</a>
                                <a href="add_grade.php?course_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">إضافة علامات</a>
                                <a href="delete_course.php?id=<?php echo $row['id']; ?>" 
                   onclick="return confirm('هل أنت متأكد من حذف هذه المادة؟ سيتم حذف جميع الملفات والعلامات المرتبطة بها!');" 
                   class="btn btn-sm btn-danger">حذف</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>