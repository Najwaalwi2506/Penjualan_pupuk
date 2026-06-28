<?php
include '../Koneksi.php';
check_login();
check_role(['admin']);

// Ambil statistik
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE is_active=1"))['total'];
$total_toko = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM toko WHERE is_active=1"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_penjualan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(grand_total) as total FROM pesanan WHERE status='selesai'"))['total'] ?? 0;

// ============================================================
// TAMBAHAN: Produk baru diinput/diupdate penjual (7 hari terakhir)
// ============================================================
$produk_baru = mysqli_query($koneksi, "
    SELECT 
        pr.id,
        pr.jumlah_stok,
        pr.harga_jual,
        pr.created_at,
        pr.updated_at,
        jp.nama_jenis,
        jp.satuan,
        kp.nama AS kategori,
        t.nama_toko,
        u.nama AS nama_penjual,
        CASE 
            WHEN pr.created_at = pr.updated_at THEN 'baru'
            ELSE 'diupdate'
        END AS aksi
    FROM produk pr
    JOIN jenis_produk jp  ON pr.jenis_produk_id = jp.id
    JOIN kategori_produk kp ON jp.kategori_id = kp.id
    JOIN toko t           ON pr.toko_id = t.id
    JOIN users u          ON t.user_id = u.id
    WHERE pr.updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY pr.updated_at DESC
    LIMIT 10
");

// Hitung total produk baru hari ini (untuk badge notifikasi sidebar)
$badge_produk_baru = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM produk
    WHERE DATE(updated_at) = CURDATE()
"))['total'];

// Pesanan terbaru
$pesanan_terbaru = mysqli_query($koneksi, "
    SELECT p.*, u.nama as pembeli, t.nama_toko 
    FROM pesanan p
    JOIN users u ON p.pembeli_id = u.id
    JOIN toko t ON p.toko_id = t.id
    ORDER BY p.created_at DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Badge notifikasi di sidebar */
        .notif-badge {
            display: inline-block;
            background: #e53e3e;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 20px;
            margin-left: 6px;
            vertical-align: middle;
            line-height: 1.6;
        }

        /* Label aksi produk */
        .tag-baru    { background: #c6f6d5; color: #22543d; font-size: 11px; padding: 2px 8px; border-radius: 12px; font-weight: 600; }
        .tag-update  { background: #bee3f8; color: #2a4365; font-size: 11px; padding: 2px 8px; border-radius: 12px; font-weight: 600; }
        .tag-pupuk   { background: #fefcbf; color: #744210; font-size: 11px; padding: 2px 8px; border-radius: 12px; }
        .tag-bahanbaku { background: #fed7e2; color: #702459; font-size: 11px; padding: 2px 8px; border-radius: 12px; }

        /* Info kosong */
        .empty-state { text-align: center; padding: 30px; color: #999; font-size: 14px; }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #444;">
            <h3 style="color: #667eea; font-size: 20px;">🌾 Admin</h3>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-title">Menu Utama</li>
            <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
            <li><a href="users.php">👥 Kelola User</a></li>
            <!-- Badge muncul jika ada produk baru hari ini -->
            <li>
                <a href="toko.php">
                    🏪 Kelola Toko
                    <?php if ($badge_produk_baru > 0): ?>
                        <span class="notif-badge"><?php echo $badge_produk_baru; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li><a href="pesanan.php">📦 Pesanan</a></li>
            <li><a href="laporan.php">📈 Laporan Penjualan</a></li>
            <li class="sidebar-title">Pengaturan</li>
            <li><a href="kategori.php">🏷️ Kategori Produk</a></li>
            <li><a href="jenis.php">📋 Jenis Produk</a></li>
            <li class="sidebar-title">Akun</li>
            <li><a href="../auth/logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- NAVBAR -->
        <div class="navbar">
            <div class="navbar-brand">Admin Panel</div>
            <div class="navbar-right">
                <div class="navbar-user">
                    <span><?php echo $_SESSION['nama']; ?></span>
                </div>
                <div class="navbar-links">
                    <a href="../auth/logout.php">Logout</a>
                </div>
            </div>
        </div>
        
        <h1 class="page-title">📊 Dashboard Admin</h1>
        
        <!-- STATS ROW -->
        <div class="grid grid-4">
            <div class="stat-box blue">
                <div class="stat-label">Total User</div>
                <div class="stat-number"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-box green">
                <div class="stat-label">Total Toko</div>
                <div class="stat-number"><?php echo $total_toko; ?></div>
            </div>
            <div class="stat-box orange">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-number"><?php echo $total_pesanan; ?></div>
            </div>
            <div class="stat-box red">
                <div class="stat-label">Total Penjualan</div>
                <div class="stat-number"><?php echo format_rupiah($total_penjualan); ?></div>
            </div>
        </div>

        <!-- ================================================ -->
        <!-- SECTION BARU: AKTIVITAS PRODUK PENJUAL           -->
        <!-- ================================================ -->
        <div class="card" style="margin-top: 30px;">
            <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <span>📦 Aktivitas Input Produk Penjual <small style="font-weight:400; color:#999;">(7 hari terakhir)</small></span>
                <?php if ($badge_produk_baru > 0): ?>
                    <span style="background:#e53e3e; color:#fff; font-size:12px; padding:3px 10px; border-radius:20px;">
                        <?php echo $badge_produk_baru; ?> produk baru hari ini
                    </span>
                <?php endif; ?>
            </div>
            <div style="overflow-x: auto;">
                <?php if (mysqli_num_rows($produk_baru) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Penjual</th>
                            <th>Nama Toko</th>
                            <th>Kategori</th>
                            <th>Jenis Produk</th>
                            <th>Jumlah Stok</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($produk_baru)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_penjual']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_toko']); ?></td>
                            <td>
                                <?php if ($row['kategori'] === 'Pupuk'): ?>
                                    <span class="tag-pupuk">🌿 Pupuk</span>
                                <?php else: ?>
                                    <span class="tag-bahanbaku">🪣 Bahan Baku</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_jenis']); ?></td>
                            <td><?php echo number_format($row['jumlah_stok'], 0, ',', '.') . ' ' . $row['satuan']; ?></td>
                            <td><?php echo format_rupiah($row['harga_jual']); ?>/<?php echo $row['satuan']; ?></td>
                            <td>
                                <?php if ($row['aksi'] === 'baru'): ?>
                                    <span class="tag-baru">✨ Baru</span>
                                <?php else: ?>
                                    <span class="tag-update">🔄 Diupdate</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap; color:#666; font-size:13px;">
                                <?php echo date('d/m/Y H:i', strtotime($row['updated_at'])); ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="empty-state">
                        Belum ada penjual yang input atau update produk dalam 7 hari terakhir.
                    </div>
                <?php endif; ?>
            </div>
            <div style="padding: 12px 16px; border-top: 1px solid #eee; text-align:right;">
                <a href="toko.php" style="font-size:13px; color:#667eea;">Lihat semua toko →</a>
            </div>
        </div>
        
        <!-- PESANAN TERBARU -->
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">Pesanan Terbaru</div>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pembeli</th>
                            <th>Toko</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($pesanan_terbaru)): ?>
                        <tr>
                            <td><?php echo $row['kode_pesanan']; ?></td>
                            <td><?php echo $row['pembeli']; ?></td>
                            <td><?php echo $row['nama_toko']; ?></td>
                            <td><?php echo format_rupiah($row['grand_total']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $row['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- end main-content -->
</div><!-- end wrapper -->
</body>
</html>