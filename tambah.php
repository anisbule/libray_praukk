<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok = $_POST['stok'];

    // Proses Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Beri nama unik agar file tidak tertimpa jika namanya sama
    $nama_foto_baru = date('dmYHis') . $foto;
    $path = "../../assets/img/" . $nama_foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        // Query disesuaikan: Tanpa kolom 'tahun' karena di DB kamu tidak ada
        $query = "INSERT INTO books (judul, penulis, stok, foto) VALUES ('$judul', '$penulis', '$stok', '$nama_foto_baru')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Buku berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        body { display: flex; font-family: sans-serif; margin: 0; background: #f4f4f4; }
        .sidebar { width: 250px; background: #4e73df; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; }
        .content { margin-left: 270px; padding: 40px; flex: 1; }
        
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .form-box h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: #1cc88a; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📚 Admin</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="index.php">Buku</a>
    <a href="../user/index.php">User</a>
    <a href="../peminjaman/index.php">Peminjaman</a>
    <a href="../../perpustakaan/logout.php">Logout</a>
</div>

<div class="content">
    <div class="form-box">
        <h2>Tambah Buku Baru</h2>
       <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
        <label>Judul Buku</label>
        <input type="text" name="judul" placeholder="Masukkan judul buku..." required>

        <label>Penulis</label>
        <input type="text" name="penulis" placeholder="Nama penulis..." required>

        <label>Genre / Kategori Buku</label>
        <select name="kategori" required>
            <option value="">-- Pilih Genre --</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Sains">Sains</option>
            <option value="Sejarah">Sejarah</option>
            <option value="Romance">Romance</option>
            <option value="Remaja">Remaja</option>
            <option value="Slice of Life">Slice of Life</option>
            <option value="Non-fiksi">Non-fiksi</option>
             <option value="Aksi">Aksi</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Stok</label>
        <input type="number" name="stok" placeholder="Jumlah stok..." required>

        <label>Foto Sampul</label>
        <input type="file" name="foto" required>

        <button type="submit" class="btn-add" style="width: 100%; border: none; cursor: pointer;">
            Simpan Buku
        </button>
        
        <a href="index.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888;">Kembali ke Daftar</a>
    </form>
</div>
</div>

</body>
</html>