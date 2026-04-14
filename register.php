<?php
include "../koneksi.php";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $role = 'user'; // Default akun baru adalah user

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah digunakan, cari yang lain!');</script>";
    } else {
        if ($password === $confirm_password) {
            // Simpan ke database (Gunakan password_hash untuk keamanan jika perlu)
            $query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
            
            if ($query) {
                echo "<script>
                        alert('Pendaftaran Berhasil! Silakan Login.');
                        window.location='login.php';
                      </script>";
            } else {
                echo "<script>alert('Gagal mendaftar, coba lagi.');</script>";
            }
        } else {
            echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Library</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <div class="login-box">
        <h2>Daftar Akun</h2>
        <p>Silakan buat akun untuk meminjam buku</p>
        
        <form action="" method="POST">
            <div class="input-group" style="text-align: left; margin-bottom: 15px;">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username">
            </div>
            
            <div class="input-group" style="text-align: left; margin-bottom: 15px;">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>

            <div class="input-group" style="text-align: left; margin-bottom: 20px;">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" required placeholder="Ulangi password">
            </div>
            
            <button type="submit" name="register" class="btn-login" style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: white; color: #4e73df; font-weight: bold; cursor: pointer;">
                DAFTAR SEKARANG
            </button>
        </form>
    </div>
</body>
</html>