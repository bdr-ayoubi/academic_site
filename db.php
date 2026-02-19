<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "academic_db";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
session_start();
?>