<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET['id'];

// 1. Ambil data peminjaman untuk tahu judul buku apa yang dipinjam
$data_pinjam = mysqli_query($conn, "SELECT * FROM borrowed WHERE id='$id'");
$row = mysqli_fetch_assoc($data_pinjam);
$judul_buku = $row['books_judul'];

if ($row) {
    // 2. Update status menjadi 'dipinjam'
    $update_status = mysqli_query($conn, "UPDATE borrowed SET status='dipinjam' WHERE id='$id'");

    if ($update_status) {
        // 3. Kurangi stok buku di tabel books
        mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE judul = '$judul_buku'");

        echo "<script>
                alert('Peminjaman telah disetujui dan stok buku dikurangi!');
                window.location='index.php';
              </script>";
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($conn);
    }
} else {
    echo "Data tidak ditemukan!";
}
?>