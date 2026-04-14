<?php
session_start();
include "../../koneksi.php";

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil data untuk tahu judul bukunya
    $query_cari = mysqli_query($conn, "SELECT * FROM borrowed WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query_cari);

    if ($data) {
        $judul = $data['books_judul'];

        // 2. Update status jadi dikembalikan
        $update = mysqli_query($conn, "UPDATE borrowed SET status = 'dikembalikan' WHERE id = '$id'");

        if ($update) {
            // 3. Tambah stok buku (+1)
            mysqli_query($conn, "UPDATE books SET stok = stok + 1 WHERE judul = '$judul'");

            echo "<script>
                    alert('Berhasil mengembalikan buku!');
                    window.location.href = '/perpus_annisa_XIIRPL/user/peminjaman.php';
                  </script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.history.back();</script>";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>