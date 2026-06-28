<?php
include '../Koneksi.php';
check_login();
check_role(['admin']);

// Ambil data admin yang login
$admin_id = $_SESSION['user_id'];
$admin = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id, nama, email, role FROM users WHERE id='" . (int)$admin_id . "'"));

// Ambil statistik user (untuk halaman ini)
$users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY created_at DESC");
$total = mysqli_num_rows($users);

// Ambil produk yang "dijual" oleh user yang bertipe penjual.
// Karena admin biasanya bukan penjual, di sini kita tampilkan ringkasan: semua produk milik penjual yang aktif.
// Kalau suatu saat admin juga role=penjual dan punya toko, query bisa diganti sesuai kebutuhan.
$produk_nav = mysqli_query($koneksi, "
    SELECT p.id, j.nama_jenis, p.harga_jual, p.jumlah_stok, p.is_tersedia,
           t.nama_toko
    FROM produk p
    JOIN toko t ON p.toko_id = t.id
    JOIN jenis_produk j ON p.jenis_produk_id = j.id
    WHERE t.is_active=1 AND p.is_tersedia=1
    ORDER BY p.created_at DESC
    LIMIT 8
");


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #444;">
            <h3 style="color: #667eea; font-size: 18px;"> Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-title">Menu Utama</li>
            <li><a href="index.php"> Dashboard</a></li>
            <li><a href="users.php" class="active" Kelola User</a></li>
            <li><a href="kelola_toko.php"> Kelola Toko</a></li>
            <li><a href="kelola_pesanan.php"> Kelola Pesanan</a></li>
            <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li><a href="kelola_kategori.php"> Kategori & Jenis Produk</a></li>
            <li class="sidebar-title">Akun</li>
            <li><a href="../auth/logout.php"> Logout</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- NAVBAR (USER NAVBAR untuk admin) -->
        <div class="navbar">
            <div class="navbar-brand"> Kelola User</div>

            <div class="navbar-right">
                <div class="navbar-user" style="display:flex; align-items:center; gap:12px;">
                    <div style="text-align:right;">
                        <div style="font-weight:700; color:#fff;">@<?php echo htmlspecialchars($admin['nama'] ?? ($_SESSION['nama'] ?? 'Admin')); ?></div>
                        <div style="font-size:12px; opacity:.9; color:#e6e6e6;">Role: <?php echo htmlspecialchars($admin['role'] ?? ($_SESSION['role'] ?? 'admin')); ?></div>
                    </div>

                    <div class="navbar-links" style="display:flex; align-items:center; gap:10px;">
                        <a href="index.php">Dashboard</a>
                        <a href="../auth/logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tambahan: panel ringkasan produk di navbar (admin bisa lihat konteks penjual/produk) -->
        
       <h1 class="page-title">👥 Kelola User</h1>
<p class="page-subtitle">Total: <?php echo $total; ?> user terdaftar</p>

<?php
if (isset($_GET['status'])) {

    if ($_GET['status'] == 'hapus') {
        echo "<div style='padding:10px; margin-bottom:15px; background:#d4edda; color:#155724; border-radius:5px;'>
                ✅ User berhasil dihapus.
              </div>";
    }

    if ($_GET['status'] == 'nonaktif') {
        echo "<div style='padding:10px; margin-bottom:15px; background:#fff3cd; color:#856404; border-radius:5px;'>
                ⚠️ User memiliki riwayat transaksi sehingga akun dinonaktifkan.
              </div>";
    }

    if ($_GET['status'] == 'self') {
        echo "<div style='padding:10px; margin-bottom:15px; background:#f8d7da; color:#721c24; border-radius:5px;'>
                ❌ Anda tidak dapat menghapus akun sendiri.
              </div>";
    }
}
?>

<div style="margin: 0 0 16px 0; display:flex; justify-content:flex-end;">
    <a class="btn btn-primary" href="users_tambah.php">➕ Tambah User</a>
</div>
      


        <div class="card">
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Rewind produk_nav tidak perlu; kita sudah habis loop
                        while ($row = mysqli_fetch_assoc($users)) { ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <?php
                                if ($row['role'] === 'admin') {
                                    echo '<span style="background: #667eea; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">Admin</span>';
                                } elseif ($row['role'] === 'penjual') {
                                    echo '<span style="background: #f5576c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">Penjual</span>';
                                } else {
                                    echo '<span style="background: #4facfe; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">Pembeli</span>';
                                }
                                ?>
                            </td>
                            <td><?php echo $row['is_active'] ? '✓ Aktif' : '✗ Nonaktif'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                            <td>
    <div class="table-actions" style="display:flex; gap:8px;">

        <a class="btn btn-secondary btn-sm"
           href="users_edit.php?id=<?php echo (int)$row['id']; ?>">
           Edit
        </a>

        <?php if($row['is_active']) { ?>

            <a class="btn btn-danger btn-sm"
               href="users_delete.php?id=<?php echo (int)$row['id']; ?>"
               onclick="return confirm('Yakin ingin menonaktifkan/menghapus user?')">
               Hapus
            </a>

        <?php } else { ?>

            <a class="btn btn-success btn-sm"
               href="users_aktifkan.php?id=<?php echo (int)$row['id']; ?>"
               onclick="return confirm('Aktifkan kembali user ini?')">
               Aktifkan
            </a>

        <?php } ?>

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

