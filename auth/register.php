<?php
include '../Koneksi.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($koneksi, $_POST['nama']);
    $angkatan = sanitize($koneksi, $_POST['angkatan']);
    $jenis = sanitize($koneksi, $_POST['jenis_keanggotaan']);
    $alamat = sanitize($koneksi, $_POST['alamat']);
    $no_telp = sanitize($koneksi, $_POST['no_telp']);
    $email = sanitize($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Validasi
    if (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $password_confirm) {
        $error = 'Password tidak cocok!';
    } elseif (empty($no_telp)) {
        $error = 'No telepon wajib diisi!';
    } else {
        // Cek email
        $cek_email = mysqli_query($koneksi, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            // Insert user baru
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $role = ($jenis == 'penjual') ? 'penjual' : 'pembeli';
            
            $query = "INSERT INTO users (nama, angkatan, jenis_keanggotaan, alamat, no_telp, email, password, role, is_active) 
                      VALUES ('$nama', '$angkatan', '$jenis', '$alamat', '$no_telp', '$email', '$password_hash', '$role', 1)";
            
            if (mysqli_query($koneksi, $query)) {
                $success = true;
                // Jika penjual, buat toko otomatis
                if ($jenis == 'penjual') {
                    $user_id = mysqli_insert_id($koneksi);
                    $nama_toko = "Toko " . $nama;
                    $query_toko = "INSERT INTO toko (user_id, nama_toko, is_active) VALUES ($user_id, '$nama_toko', 1)";
                    mysqli_query($koneksi, $query_toko);
                }
            } else {
                $error = 'Gagal membuat akun: ' . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Penjualan Pupuk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #555; font-weight: 500; }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea { resize: vertical; min-height: 80px; }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { transform: translateY(-2px); }
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        .alert-danger { background: #fee; color: #c33; border-color: #c33; }
        .alert-success { background: #efe; color: #3c3; border-color: #3c3; }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #667eea; text-decoration: none; font-weight: 500; }
        .links a:hover { text-decoration: underline; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌾 Daftar Akun Baru</h1>
        
        <?php if ($error) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>
        
        <?php if ($success) { ?>
            <div class="alert alert-success">
                ✓ Akun berhasil dibuat! <a href="../index.php">Login di sini</a>
            </div>
        <?php } else { ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label for="angkatan">Angkatan/Alumni *</label>
                    <input type="text" id="angkatan" name="angkatan" placeholder="2020, 2019, dll" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="no_telp">No Telepon *</label>
                <input type="text" id="no_telp" name="no_telp" placeholder="0812xxxxxxx" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="password_confirm">Konfirmasi Password *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="jenis_keanggotaan">Jenis Keanggotaan *</label>
                <select id="jenis_keanggotaan" name="jenis_keanggotaan" required>
                    <option value="">-- Pilih --</option>
                    <option value="penjual">Penjual (Input & Jual Produk)</option>
                    <option value="bukan_penjual">Pembeli (Hanya Belanja)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="alamat">Alamat Lengkap *</label>
                <textarea id="alamat" name="alamat" required></textarea>
            </div>
            
            <button type="submit">Daftar Akun</button>
        </form>
        
        <?php } ?>
        
        <div class="links">
            <p>Sudah punya akun? <a href="../index.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>
