<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../perpustakaan/login.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        /* Mengatur agar konten utama tidak tertutup sidebar */
        .container { display: flex; }
        .content { flex: 1; padding: 20px; background-color: #f4f7f6; }

        /* Membuat Grid untuk Kartu Buku */
        .grid { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 25px; 
            justify-content: flex-start;
        }

        /* Mengatur Kartu agar elemennya berurutan ke bawah (Column) */
        .card { 
            width: 220px; 
            background: #fff; 
            border-radius: 12px; 
            padding: 15px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column; /* Ini yang membuat konten menyusun ke bawah */
            align-items: center;
            text-align: center;
        }

        .card img { 
            width: 100%; 
            height: 280px; 
            object-fit: cover; 
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .card h3 { font-size: 1.1rem; margin: 10px 0 5px; color: #333; }
        .card p { font-size: 0.9rem; color: #666; margin: 2px 0; }

        .btn { 
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            color: #fff;
        }
        .btn-pinjam { background-color: #4e73df; }
        .btn-kembali { background-color: #e74a3b; }
    </style>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="buku.php">📖 Daftar Buku</a>
        <a href="peminjaman.php">📦 Peminjaman</a>
        <a href="../perpustakaan/logout.php">🚪 Logout</a>
    </div>

    <div class="content">
        <h2>Daftar Buku</h2>
        <div class="grid">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM books");
            while ($d = mysqli_fetch_assoc($query)) {
                $judul = $d['judul'];
                
                // Cek status pinjam
                $cek = mysqli_query($conn, "SELECT * FROM borrowed WHERE username='$username' AND books_judul='$judul'");
                $sudah = mysqli_num_rows($cek) > 0;
                
                // Cek kolom foto (pastikan sudah tambah kolom foto di DB)
                $file_foto = !empty($d['foto']) ? $d['foto'] : 'default.jpg';
            ?>
            <div class="card">
                <img src="../assets/img/<?php echo $file_foto; ?>" alt="Cover">
                
                <h3><?php echo $d['judul']; ?></h3>
                <p><strong>Penulis:</strong> <?php echo $d['penulis']; ?></p>
                <p><strong>Stok:</strong> <?php echo $d['stok']; ?></p>

                <?php if ($sudah): ?>
                    <a href="proses_kembali.php?judul=<?php echo urlencode($judul); ?>" class="btn btn-kembali">Kembalikan</a>
                <?php else: ?>
                    <a href="proses_pinjam.php?judul=<?php echo urlencode($judul); ?>" class="btn btn-pinjam">Pinjam</a>
                <?php endif; ?>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>