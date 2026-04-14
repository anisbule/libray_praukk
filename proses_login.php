<?php
session_start();
include "../koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE username='$username' 
    AND password='$password'
");

$data = mysqli_fetch_assoc($query);

if ($data) {

    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    if ($data['role'] == "admin") {
        header("Location: http://localhost/perpus_annisa_XIIRPL/admin/dashboard.php");
    } else {
        header("Location: http://localhost/perpus_annisa_XIIRPL/user/dashboard.php");
    }

    exit;

} else {
    echo "Login gagal";
}
?>