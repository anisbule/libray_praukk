<?php
include "../../koneksi.php";

$id = $_GET['id'];
$aksi = $_GET['aksi'];
$tgl_sekarang = date('Y-m-d H:i:s');

if ($aksi == 'setujui') {
    // Admin menyetujui, status berubah jadi 'dipinjam'
    $sql = "UPDATE borrowed SET status = 'dipinjam' WHERE id = '$id'";
} elseif ($aksi == 'selesai') {
    // Admin memvalidasi pengembalian, status 'selesai' dan catat tanggalnya
    $sql = "UPDATE borrowed SET status = 'selesai', tanggal_kembali = '$tgl_sekarang' WHERE id = '$id'";
}

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Gagal memproses data: " . mysqli_error($conn);
}
?>