<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "../../koneksi.php";

// Pastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis  = mysqli_real_escape_string($conn, $_POST['penulis']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok     = mysqli_real_escape_string($conn, $_POST['stok']);

    // Proses Upload Foto
    $foto     = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    $ekstensi = pathinfo($foto, PATHINFO_EXTENSION);
    
    // Beri nama unik agar tidak bentrok
    $nama_foto_baru = time() . "_" . $foto;
    $path = "../../assets/img/" . $foto;

    if (move_uploaded_file($tmp_name, $path)) {
        // Simpan ke Database
        $query = "INSERT INTO books (judul, penulis, kategori, stok, foto) 
                  VALUES ('$judul', '$penulis', '$kategori', '$stok', '$foto')";
        
        if (mysqli_query($conn, $query)) {
            // JIKA BERHASIL: Langsung pindah ke index.php
            header("Location: index.php?status=sukses");
            exit;
        } else {
            // JIKA GAGAL SQL: Tampilkan errornya
            die("Error Database: " . mysqli_error($conn));
        }
    } else {
        die("Gagal mengunggah foto. Pastikan folder ../../assets/img/ sudah ada.");
    }
} else {
    // Jika diakses langsung tanpa form, kembalikan ke tambah.php
    header("Location: tambah.php");
    exit;
}
?>