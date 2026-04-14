<?php
session_start();
include "../../koneksi.php";

if (isset($_POST['simpan'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')");
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User - Admin</title>
    <link rel="stylesheet" href="../../style.css">
    <style>
        .form-card { background: white; padding: 30px; border-radius: 15px; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #ddd; }
        button { width: 100%; background: #4e73df; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body style="background: #f0f2f5;">
    <div class="form-card">
        <h3>Tambah User Baru</h3>
        <form method="POST">
            <input type="text" name="username" placeholder="Masukkan Username" required>
            <input type="password" name="password" placeholder="Masukkan Password" required>
            <select name="role">
                <option value="user">User / Siswa</option>
                <option value="admin">Administrator</option>
            </select>
            <button type="submit" name="simpan">Simpan User</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#888; text-decoration:none;">Batal</a>
        </form>
    </div>
</body>
</html>