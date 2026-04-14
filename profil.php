<?php
session_start();
include "../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../perpustakaan/login.php");
    exit;
}

$username_session = $_SESSION['username'];

// Ambil data admin dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username_session'");
$data = mysqli_fetch_assoc($query);

// Logika Update Password
$pesan = "";
if (isset($_POST['update_password'])) {
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password_baru === $konfirmasi) {
        $update = mysqli_query($conn, "UPDATE users SET password = '$password_baru' WHERE username = '$username_session'");
        if ($update) {
            $pesan = "<div class='alert success'>Password berhasil diperbarui!</div>";
        }
    } else {
        $pesan = "<div class='alert danger'>Konfirmasi password tidak cocok!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin - Library</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f8f9fc; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); color: white; }

        .main-content { margin-left: 250px; flex: 1; padding: 40px; }
        
        .profile-container {
            background: white;
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .profile-header { text-align: center; margin-bottom: 30px; }
        .profile-header img { 
            width: 100px; height: 100px; border-radius: 50%; 
            border: 4px solid #4e73df; margin-bottom: 15px; 
        }

        .info-group { margin-bottom: 20px; }
        .info-group label { display: block; color: #888; font-size: 13px; margin-bottom: 5px; }
        .info-group p { font-size: 18px; font-weight: 600; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px; }

        hr { border: 0; border-top: 1px solid #eee; margin: 30px 0; }

        form input {
            width: 100%; padding: 12px; margin-bottom: 15px;
            border: 1px solid #ddd; border-radius: 8px; outline: none;
        }

        button {
            width: 100%; padding: 12px; background: #4e73df; color: white;
            border: none; border-radius: 8px; cursor: pointer; font-weight: bold;
        }
        button:hover { background: #2e59d9; }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 14px; }
        .alert.success { background: #d1e7dd; color: #0f5132; }
        .alert.danger { background: #f8d7da; color: #842029; }
        
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #4e73df; font-weight: bold; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="buku/index.php">📖 Data Buku</a>
        <a href="user/index.php">👥 Data User</a>
        <a href="peminjaman/index.php">📋 Peminjaman</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="../perpustakaan/logout.php" style="color: #ffcccc;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <div class="profile-container">
            <div class="profile-header">
                <img src="https://ui-avatars.com/api/?name=<?php echo $data['username']; ?>&background=4e73df&color=fff&size=128" alt="Avatar">
                <h2>Profil Administrator</h2>
            </div>

            <?php echo $pesan; ?>

            <div class="info-group">
                <label>Nama Pengguna / Username</label>
                <p><?php echo $data['username']; ?></p>
            </div>

            <div class="info-group">
                <label>Hak Akses</label>
                <p style="text-transform: capitalize;"><?php echo $data['role']; ?></p>
            </div>

            <hr>

            <h3>Ganti Password</h3>
            <p style="font-size: 13px; color: #888; margin-bottom: 20px;">Silakan isi formulir di bawah ini jika ingin mengganti password.</p>
            
            <form method="POST">
                <input type="password" name="password_baru" placeholder="Password Baru" required>
                <input type="password" name="konfirmasi_password" placeholder="Konfirmasi Password Baru" required>
                <button type="submit" name="update_password">Simpan Perubahan</button>
            </form>
        </div>
    </div>

</body>
</html>