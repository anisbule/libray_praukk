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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }

        /* Sidebar Seragam dengan Dashboard User */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
        .sidebar a.active { background: rgba(0,0,0,0.2); }

        /* Content Area */
        .content { margin-left: 250px; flex: 1; padding: 30px; }
        .content h2 { margin-bottom: 20px; color: #333; }
        
        /* Table Style */
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background-color: #f8f9fc; color: #4e73df; text-transform: uppercase; font-size: 13px; }

        /* Status Badge */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-pending { background-color: #ffeeba; color: #856404; }
        .badge-success { background-color: #d4edda; color: #155724; }
        
        .empty-state { text-align: center; padding: 40px; color: #888; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="buku.php">📖 Buku</a>
        <a href="peminjaman.php" class="active">📦 Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../perpustakaan/logout.php" style="color: #ffcccc;">🚪 Logout</a>
    </div>

    <div class="content">
        <h2>Riwayat Peminjaman Saya</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Ambil data hanya milik user yang sedang login
                    $query = mysqli_query($conn, "SELECT * FROM borrowed WHERE username='$username' ORDER BY id DESC");
                    
                    if (mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) {
                            $status_class = ($row['status'] == 'pending') ? 'badge-pending' : 'badge-success';
                            $tgl = isset($row['tgl_pinjam']) ? date('d M Y', strtotime($row['tgl_pinjam'])) : '-';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $row['books_judul']; ?></strong></td>
                        <td><?php echo $tgl; ?></td>
                        <td>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' class='empty-state'>Kamu belum meminjam buku apapun.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>