<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

// Query untuk mengambil data user dan menghitung total pinjaman/lama pinjam secara join
$query = mysqli_query($conn, "SELECT users.*, 
    (SELECT COUNT(*) FROM borrowed WHERE username = users.username AND status = 'dipinjam') as total_pinjam
    FROM users ORDER BY role ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User - Library</title>
    <style>
        /* Menggunakan style dasar dari file index.php Anda agar serasi */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a.active { background: rgba(255,255,255,0.2); }
        .content { margin-left: 250px; flex: 1; padding: 30px; }
        
        .table-container { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        table th { color: #4e73df; background: #f8f9fc; font-size: 13px; text-transform: uppercase; }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .badge-admin { background: #fee2e2; color: #ef4444; }
        .badge-user { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fff7ed; color: #c2410c; border: 1px solid #fdba74; }
        
        .btn-add { background: #4e73df; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        .action-link { text-decoration: none; font-size: 13px; margin-right: 10px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Admin</h2>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../buku/index.php">Data Buku</a>
        <a href="index.php" class="active">Data User</a>
        <a href="../peminjaman/index.php">Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../../perpustakaan/logout.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="content">
        <h2>Manajemen Data User</h2>
        <p style="color: #666; margin-bottom: 20px;">Daftar akun dan status peminjaman siswa.</p>

        <a href="tambah_user.php" class="btn-add">+ Tambah User Baru</a>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Buku Dipinjam</th>
                        <th>Peringatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) { 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $row['username']; ?></strong></td>
                        <td>
                            <span class="badge <?php echo ($row['role'] == 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td><?php echo $row['total_pinjam']; ?> Buku</td>
                        <td>
                            <?php if($row['total_pinjam'] > 3): ?>
                                <span class="badge badge-warning">⚠️ Limit Hampir Habis</span>
                            <?php elseif($row['total_pinjam'] == 0): ?>
                                <span style="color: #ccc;">-</span>
                            <?php else: ?>
                                <span style="color: #28a745;">Aman</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['username'] != $_SESSION['username']): ?>
                                <a href="proses_user.php?id=<?php echo $row['id']; ?>&aksi=nonaktifkan" 
                                   class="action-link" style="color: #ef4444;" 
                                   onclick="return confirm('Nonaktifkan user karena pelanggaran/kerusakan?')">Nonaktifkan</a>
                                
                                <a href="proses_user.php?id=<?php echo $row['id']; ?>&aksi=hapus" 
                                   class="action-link" style="color: #6b7280;"
                                   onclick="return confirm('Hapus akun secara permanen?')">Hapus</a>
                            <?php else: ?>
                                <small style="color: #aaa;">(Akun Anda)</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>