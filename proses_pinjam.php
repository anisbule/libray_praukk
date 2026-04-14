<?php
session_start();
include "../koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../perpustakaan/login.php");
    exit;
}

$username = $_SESSION['username'];

$judul = mysqli_real_escape_string($conn, $_GET['judul']);

$cek = mysqli_query($conn, "
    SELECT * FROM borrowed 
    WHERE username='$username' 
    AND books_judul='$judul'
");

$ada = mysqli_num_rows($cek) > 0;

if (!$ada) {
    $query = mysqli_query($conn, "
        INSERT INTO borrowed (username, books_judul, status)
        VALUES ('$username', '$judul', 'pending')
    ");

    if ($query) {
        echo "<script>alert('Buku berhasil diajukan untuk dipinjam!'); window.location='buku.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Anda sudah meminjam buku ini.'); window.location='buku.php';</script>";
}

exit;
?>