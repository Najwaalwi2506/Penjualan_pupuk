<?php
include 'Koneksi.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'penjual') {
        header('Location: penjual/dashboard.php');
        exit;
    } elseif ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    } else {
        header('Location: pembeli/dashboard.php');
        exit;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email    = sanitize($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query  = "SELECT * FROM users WHERE email = '$email' AND is_active = 1";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password']) || md5($password) == $user['password']) {
            $_SESSION['user_id']           = $user['id'];
            $_SESSION['nama']              = $user['nama'];
            $_SESSION['email']             = $user['email'];
            $_SESSION['role']              = $user['role'];
            $_SESSION['jenis_keanggotaan'] = $user['jenis_keanggotaan'];

            if ($user['role'] == 'penjual')     header('Location: penjual/dashboard.php');
            elseif ($user['role'] == 'admin')   header('Location: admin/dashboard.php');
            else                                header('Location: pembeli/dashboard.php');
            exit;
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Email tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Penjualan Pupuk PTS Jatim</title>
    <style>
        /* ── Reset ── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        /* ── Palet coklat ── */
        :root {
            --brown-50:  #FAF5EE;
            --brown-100: #F0E2C8;
            --brown-200: #DEBB85;
            --brown-300: #C8963E;
            --brown-400: #A97220;
            --brown-500: #8A5A12;
            --brown-600: #6B430B;
            --brown-700: #4D2E06;
            --brown-800: #301B02;
            --green-soft: #EAF3DE;
            --green-mid:  #639922;
            --green-dark: #27500A;
            --white: #ffffff;
            --error-bg: #FCEBEB;
            --error-text: #791F1F;
            --error-border: #F09595;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--brown-50);
            background-image:
                radial-gradient(circle at 15% 20%, rgba(200,150,62,0.12) 0%, transparent 50%),
                radial-gradient(circle at 85% 80%, rgba(138,90,18,0.10) 0%, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* ── Wrapper kartu ── */
        .card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid var(--brown-100);
            width: 100%;
            max-width: 880px;
            display: flex;
            overflow: hidden;
        }

        /* ── Panel kiri — form ── */
        .panel-form {
            flex: 1;
            padding: 52px 44px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
        }
        .brand-icon {
            width: 42px; height: 42px;
            background: var(--brown-100);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .brand-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--brown-600);
            line-height: 1.2;
        }
        .brand-sub {
            font-size: 11px;
            color: var(--brown-400);
            font-weight: 400;
        }

        h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--brown-700);
            margin-bottom: 6px;
        }
        .sub-heading {
            font-size: 14px;
            color: var(--brown-400);
            margin-bottom: 32px;
        }

        /* Error */
        .alert {
            background: var(--error-bg);
            color: var(--error-text);
            border: 1px solid var(--error-border);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form */
        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--brown-600);
            margin-bottom: 7px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--brown-100);
            border-radius: 9px;
            font-size: 14px;
            color: var(--brown-800);
            background: var(--brown-50);
            transition: border-color .2s, background .2s;
            outline: none;
        }
        input:focus {
            border-color: var(--brown-300);
            background: var(--white);
        }
        input::placeholder { color: var(--brown-200); }

        /* Tombol login */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--brown-500);
            color: var(--white);
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: .3px;
            transition: background .2s, transform .1s;
            margin-top: 4px;
        }
        .btn-login:hover  { background: var(--brown-600); }
        .btn-login:active { transform: scale(0.99); }

        /* Link daftar */
        .link-area {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: var(--brown-400);
        }
        .link-area a {
            color: var(--brown-500);
            font-weight: 700;
            text-decoration: none;
        }
        .link-area a:hover { text-decoration: underline; }

        /* ── Panel kanan — info ── */
        .panel-info {
            flex: 1;
            background: var(--brown-700);
            padding: 52px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-badge {
            display: inline-block;
            background: var(--brown-500);
            color: var(--brown-100);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 28px;
            width: fit-content;
        }

        .info-headline {
            font-size: 28px;
            font-weight: 800;
            color: var(--brown-50);
            line-height: 1.35;
            margin-bottom: 16px;
        }
        .info-headline span { color: var(--brown-200); }

        .info-desc {
            font-size: 14px;
            color: var(--brown-200);
            line-height: 1.7;
            margin-bottom: 36px;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid var(--brown-600);
            margin-bottom: 28px;
        }

        /* Fitur list */
        .fitur-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--brown-400);
            margin-bottom: 14px;
        }
        .fitur-list { list-style: none; }
        .fitur-list li {
            font-size: 13px;
            color: var(--brown-100);
            padding: 6px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .fitur-list li:last-child { border-bottom: none; }
        .dot {
            width: 7px; height: 7px;
            background: var(--brown-200);
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 700px) {
            .card { flex-direction: column; }
            .panel-form { padding: 36px 28px; }
            .panel-info { padding: 36px 28px; }
            .info-headline { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="card">

        <!-- PANEL KIRI: FORM LOGIN -->
        <div class="panel-form">
            <div class="brand">
                <div class="brand-icon">🌱</div>
                <div>
                    <div class="brand-name">PTS Jatim</div>
                    <div class="brand-sub">Sistem Informasi Pupuk</div>
                </div>
            </div>

            <h2>Masuk ke akun Anda</h2>
            <p class="sub-heading">Selamat datang kembali, silakan isi data login.</p>

            <?php if ($error): ?>
                <div class="alert">⚠ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="contoh@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn-login">Masuk</button>
            </form>

            <div class="link-area">
                Belum punya akun? <a href="auth/register.php">Daftar di sini</a>
            </div>
        </div>

        <!-- PANEL KANAN: INFO -->
        <div class="panel-info">
            <div class="info-badge">Anggota PTS Jatim</div>
            <h1 class="info-headline">
                Toko Pupuk &<br><span>Bahan Baku Online</span>
            </h1>
            <p class="info-desc">
                Platform jual-beli pupuk dan bahan baku organik berkualitas
                khusus untuk anggota PTS Jatim. Kelola produk Anda atau
                belanja dari penjual terpercaya sesama anggota.
            </p>
            <hr class="divider">
            <p class="fitur-label">Fitur Tersedia</p>
            <ul class="fitur-list">
                <li><span class="dot"></span> Dashboard khusus penjual &amp; pembeli</li>
                <li><span class="dot"></span> Input &amp; update stok pupuk sesuai SOP</li>
                <li><span class="dot"></span> Keranjang belanja &amp; checkout</li>
                <li><span class="dot"></span> Konfirmasi pesanan oleh penjual</li>
                <li><span class="dot"></span> Riwayat transaksi &amp; laporan penjualan</li>
            </ul>
        </div>

    </div>
</body>
</html>