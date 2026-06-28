<?php
include '../Koneksi.php';
check_login();
check_role(['penjual']);

$user_id = $_SESSION['user_id'];
$toko = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM toko WHERE user_id = $user_id"));
$toko_id = $toko['id'];

// Ambil kategori dan jenis produk
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_produk ORDER BY nama");
$jenis = mysqli_query($koneksi, "SELECT j.*, k.nama as nama_kategori FROM jenis_produk j JOIN kategori_produk k ON j.kategori_id = k.id ORDER BY k.nama, j.nama_jenis");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div style="padding: 20px; border-bottom: 1px solid #444;">
            <h3 style="color: #667eea; font-size: 18px;">🏪 Toko Saya</h3>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-title">Menu Utama</li>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="produk.php" class="active">📦 Produk Saya</a></li>
            <li><a href="pesanan.php">📋 Pesanan Masuk</a></li>
            <li><a href="riwayat.php">📈 Riwayat Penjualan</a></li>
            <li class="sidebar-title">Pengaturan</li>
            <li><a href="toko_edit.php">⚙️ Atur Toko</a></li>
            <li class="sidebar-title">Akun</li>
            <li><a href="../auth/logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- NAVBAR -->
        <div class="navbar">
            <div class="navbar-brand">📦 Tambah Produk Baru</div>
            <div class="navbar-right">
                <div class="navbar-links">
                    <a href="produk.php">← Kembali</a>
                </div>
            </div>
        </div>
        
        <h1 class="page-title">📦 Tambah Produk Baru</h1>
        
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <form method="POST" action="proses/tambah_produk.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="jenis">Jenis Produk *</label>
                    <select id="jenis" name="jenis_produk_id" required>
                        <option value="">- Pilih Jenis Produk -</option>
                        <?php 
                        while ($row = mysqli_fetch_assoc($jenis)) {
                            echo "<option value='{$row['id']}'>{$row['nama_jenis']} ({$row['nama_kategori']})</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga Jual (Rp) *</label>
                    <input type="number" id="harga" name="harga_jual" placeholder="Rp 0" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="stok">Jumlah Stok *</label>
                    <input type="number" id="stok" name="jumlah_stok" placeholder="0" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Produk</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi produk..." rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="foto">Foto Produk</label>
                    <input type="file" id="foto" name="foto_produk" accept="image/*">
                    <small>Format: JPG, PNG (Max 2MB)</small>
                </div>
                
                <div class="form-group">
                    <label for="status">
                        <input type="checkbox" id="status" name="is_tersedia" value="1" checked>
                        Produk Tersedia
                    </label>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary btn-block">✓ Simpan Produk</button>
                    <a href="produk.php" class="btn btn-secondary btn-block">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
