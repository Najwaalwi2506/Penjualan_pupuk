<?php
include '../Koneksi.php';
check_login();
check_role(['admin']);

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_produk");
$jenis = mysqli_query($koneksi, "SELECT j.*, k.nama as kategori,
                                 COUNT(DISTINCT pe.pembeli_id) AS terjual_orang
                                 FROM jenis_produk j 
                                 JOIN kategori_produk k ON j.kategori_id = k.id 
                                 LEFT JOIN produk p ON p.jenis_produk_id = j.id
                                 LEFT JOIN detail_pesanan dp ON dp.produk_id = p.id
                                 LEFT JOIN pesanan pe ON pe.id = dp.pesanan_id
                                 GROUP BY j.id, k.nama
                                 ORDER BY k.nama, j.nama_jenis");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori & Jenis Produk - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="wrapper">

    <div class="sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #444;">
            <h3 style="color: #667eea; font-size: 18px;">👨‍💼 Admin Panel</h3>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-title">Menu Utama</li>
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="kelola_user.php">👥 Kelola User</a></li>
            <li><a href="kelola_toko.php">🏪 Kelola Toko</a></li>
            <li><a href="kelola_pesanan.php">📋 Kelola Pesanan</a></li>
            <li><a href="laporan_penjualan.php">📈 Laporan Penjualan</a></li>
            <li><a href="kelola_kategori.php" class="active">🏷️ Kategori & Jenis Produk</a></li>

            <li class="sidebar-title">Akun</li>
            <li><a href="../auth/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

        <div class="navbar">
            <div class="navbar-brand">🏷️ Kategori & Jenis Produk</div>
            <div class="navbar-right">
                <div class="navbar-links">
                    <a href="index.php">Dashboard</a>
                </div>
            </div>
        </div>

        <h1 class="page-title">🏷️ Kelola Kategori & Jenis Produk</h1>

        <!-- TABEL KATEGORI -->
        <h2 style="margin: 30px 0 20px 0; color: #333;">
            📁 Kategori Produk
        </h2>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    if (!$kategori) {
                        echo '<tr><td colspan="2">Gagal memuat kategori: '
                             . htmlspecialchars(mysqli_error($koneksi))
                             . '</td></tr>';
                    } else {

                        $noKategori = 1;

                        while ($row = mysqli_fetch_assoc($kategori)) {
                    ?>
                            <tr>
                                <td><?php echo $noKategori++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>

                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL JENIS PRODUK -->
        <h2 style="margin: 30px 0 20px 0; color: #333;">
            🏷️ Jenis Produk
        </h2>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jenis</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Jumlah Penjual</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    if (!$jenis) {
                        echo '<tr><td colspan="4">Gagal memuat jenis produk: '
                             . htmlspecialchars(mysqli_error($koneksi))
                             . '</td></tr>';
                    } else {

                        $noJenis = 1; // Nomor urut dimulai dari 1

                        while ($row = mysqli_fetch_assoc($jenis)) {
                    ?>
                            <tr>
                                <td><?php echo $noJenis++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_jenis']); ?></td>
                                <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($row['satuan'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars($row['terjual_orang'] ?? 0); ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

</body>
</html>