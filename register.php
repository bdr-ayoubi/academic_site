<?php
include 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $specialization = isset($_POST['specialization']) ? $_POST['specialization'] : NULL;

    $sql = "INSERT INTO users (name, email, password, role, specialization) VALUES ('$name', '$email', '$password', '$role', '$specialization')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        $msg = "حدث خطأ، قد يكون البريد الإلكتروني مستخدماً بالفعل.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h3>تسجيل حساب جديد</h3>
                    </div>
                    <div class="card-body">
                        <?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>الاسم الكامل</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>كلمة المرور</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>نوع الحساب</label>
                                <select name="role" id="roleSelect" class="form-control" onchange="toggleSpec()">
                                    <option value="student">طالب</option>
                                    <option value="professor">أستاذ</option>
                                </select>
                            </div>
                            <div class="mb-3" id="specDiv" style="display:none;">
                                <label>التخصص (للأساتذة)</label>
                                <select name="specialization" class="form-control">
                                    <option value="programming">برمجة</option>
                                    <option value="networks">شبكات</option>
                                    <option value="ai">ذكاء اصطناعي</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">تسجيل</button>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="index.php">لديك حساب بالفعل؟ سجل دخول</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleSpec() {
            var role = document.getElementById("roleSelect").value;
            document.getElementById("specDiv").style.display = (role === "professor") ? "block" : "none";
        }
    </script>
</body>
</html>