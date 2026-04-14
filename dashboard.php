<?php
session_start();
include "../koneksi.php";

// Proteksi User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../perpustakaan/login.php");
    exit;
}

// Ambil data pencarian jika ada
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User - Library</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f8f9fc; display: flex; min-height: 100vh; }

        /* Sidebar - Mengikuti style dashboard.php */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; z-index: 100; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 24px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); color: white; }

        .main-content { margin-left: 250px; flex: 1; display: flex; flex-direction: column; }

        /* Topbar - Sesuai request: Pencarian & Profil */
        .topbar { height: 70px; background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); sticky: top; }
        .search-form { display: flex; background: #f1f3f9; border-radius: 20px; padding: 5px 15px; width: 400px; }
        .search-form input { border: none; background: transparent; padding: 8px; outline: none; width: 100%; font-size: 14px; }
        .search-form button { border: none; background: transparent; cursor: pointer; color: #4e73df; font-weight: bold; }
        
        .profile-area { display: flex; align-items: center; gap: 12px; }
        .profile-area span { font-weight: 600; color: #555; font-size: 14px; }
        .profile-img { width: 35px; height: 35px; border-radius: 50%; background: #4e73df; color: white; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold; }

        .container { padding: 30px; }
        .welcome-section { margin-bottom: 30px; }
        .welcome-section h2 { color: #333; font-size: 24px; }
        .welcome-section p { color: #888; }

        /* Genre Section & Book Cards */
        .genre-section { margin-bottom: 40px; }
        .genre-title { font-size: 18px; font-weight: bold; color: #4e73df; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .genre-title::after { content: ''; flex: 1; height: 2px; background: #eaecf4; }

        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
        .book-card { background: white; border-radius: 12px; padding: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #eee; text-align: center; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); border-color: #4e73df; }
        .book-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 12px; }
        .book-card h4 { font-size: 14px; color: #333; margin-bottom: 5px; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .book-card p { font-size: 12px; color: #888; margin-bottom: 10px; }
        .btn-pinjam { background: #4e73df; color: white; text-decoration: none; padding: 8px 15px; border-radius: 6px; font-size: 12px; font-weight: bold; display: block; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="buku.php">📖 Daftar Buku</a>
        <a href="peminjaman.php">📋 Peminjaman Saya</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="../perpustakaan/logout.php" style="color: #ffcccc;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar">
            <form action="" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Cari judul buku atau penulis..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Cari</button>
            </form>
            <div class="profile-area">
                <span><?php echo $_SESSION['username']; ?></span>
                <div class="profile-img">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="container">
           <div class="container">
    <div class="welcome-section">
        <h2>Selamat Datang 👋, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Temukan buku favoritmu dan mulailah membaca hari ini.</p>
    </div>

    <div class="genre-section">
        <div class="genre-title">🔥 Paling Banyak Diminati</div>
        <div class="book-grid">
            <?php
            $query_populer = mysqli_query($conn, "SELECT * FROM books ORDER BY stok ASC LIMIT 4");
            while($b = mysqli_fetch_assoc($query_populer)) {
            ?>
            <div class="book-card">
                <img src="../assets/img/<?php echo $b['foto']; ?>" alt="Cover">
                <h4><?php echo $b['judul']; ?></h4>
                <p><?php echo $b['penulis']; ?></p>
                <div style="margin-bottom: 10px;">
                    <span class="badge-genre"><?php echo $b['kategori']; ?></span>
                </div>
                <a href="detail_buku.php?id=<?php echo $b['id']; ?>" class="btn-pinjam">Pinjam Buku</a>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="genre-section">
        <div class="genre-title">✨ Koleksi Terbaru</div>
        <div class="book-grid">
            <?php
            $query_baru = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC LIMIT 4");
            while($b = mysqli_fetch_assoc($query_baru)) {
            ?>
            <div class="book-card">
                <img src="../assets/img/<?php echo $b['foto']; ?>" alt="Cover">
                <h4><?php echo $b['judul']; ?></h4>
                <p><?php echo $b['penulis']; ?></p>
                <div style="margin-bottom: 10px;">
                    <span class="badge-genre"><?php echo $b['kategori']; ?></span>
                </div>
                <a href="detail_buku.php?id=<?php echo $b['id']; ?>" class="btn-pinjam">Pinjam Buku</a>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="genre-section">
        <div class="genre-title">📚 Jelajahi Buku Lainnya</div>
        <div class="book-grid">
            <?php
            // Mengambil buku secara acak (RAND) agar tampilan selalu segar bagi user
            $query_random = mysqli_query($conn, "SELECT * FROM books ORDER BY RAND() LIMIT 8");
            while($b = mysqli_fetch_assoc($query_random)) {
            ?>
            <div class="book-card">
                <img src="../assets/img/<?php echo $b['foto']; ?>" alt="Cover">
                <h4><?php echo $b['judul']; ?></h4>
                <p><?php echo $b['penulis']; ?></p>
                <a href="detail_buku.php?id=<?php echo $b['id']; ?>" class="btn-pinjam" style="background: #f1f3f9; color: #4e73df;">Lihat Detail</a>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

            <?php if (!empty($search) && mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%'")) == 0) { ?>
                <div style="text-align: center; padding: 50px; color: #888;">
                    <h3>Buku tidak ditemukan</h3>
                    <p>Coba kata kunci lain atau periksa filter Anda.</p>
                </div>
            <?php } ?>

        </div>
    </div>

</body>
</html>