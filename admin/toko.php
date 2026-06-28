<?php
include '../Koneksi.php';
check_login();
check_role(['admin']);

// List toko (penjual) + data penjual
$query = "
    SELECT t.*, u.nama as penjual, u.email, u.alamat, u.no_telp, u.angkatan
    FROM toko t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
";
$toko = mysqli_query($koneksi, $query);
if ($toko === false) {
    die('Query toko gagal: ' . mysqli_error($koneksi));
}
$total = mysqli_num_rows($toko);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Toko - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #444;">
            <h3 style="color: #667eea; font-size: 18px;">👨‍💼 Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-title">Menu Utama</li>
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="users.php">👥 Kelola User</a></li>
            <li><a href="toko.php" class="active">🏪 Kelola Toko</a></li>
            <li><a href="pesanan.php">📋 Kelola Pesanan</a></li>
            <li><a href="laporan_penjualan.php">📈 Laporan Penjualan</a></li>
            <li><a href="kelola_kategori.php">🏷️ Kategori & Jenis Produk</a></li>
            <li class="sidebar-title">Akun</li>
            <li><a href="../auth/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- NAVBAR -->
        <div class="navbar">
            <div class="navbar-brand">🏪 Kelola Toko</div>
            <div class="navbar-right">
                <div class="navbar-links">
                    <a href="index.php">Dashboard</a>
                </div>
            </div>
        </div>

        <h1 class="page-title">🏪 Kelola Toko</h1>
        <p class="page-subtitle">Total: <?php echo $total; ?> toko terdaftar</p>

        <div class="card">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Toko</th>
                            <th>Penjual</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th>Total Terjual</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($toko)) { ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['nama_toko']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['penjual']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['no_telp'] ?? ($row['telp'] ?? '-')); ?></td>
                                <td><?php echo (int)($row['total_terjual'] ?? 0); ?> produk</td>
                                <td><?php echo $row['is_active'] ? '✓ Aktif' : '✗ Nonaktif'; ?></td>
                                <td>
                                    <div class="table-actions" style="display:flex; gap:8px;">
                                        <a class="btn btn-secondary btn-sm" href="toko_detail.php?id=<?php echo (int)$row['id']; ?>">Detail</a>
                                        <a class="btn btn-danger btn-sm" href="toko_delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Yakin hapus toko ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>

