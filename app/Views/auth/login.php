<?php
/**
 * MOD-01 Autentikasi & Pengguna - Form Login
 *
 * @var string $title
 * @var array  $pengaturan
 */
$namaUsaha   = $pengaturan['nama_usaha'] ?? 'Warung Makanan Ringan';
$alamatUsaha = $pengaturan['alamat_usaha'] ?? 'Kalimojosari, Pekalongan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | SikasLia - Sistem Kasir UMKM</title>
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    
    <!-- Google Fonts: Plus Jakarta Sans (Modern, Clean & Non-Alay) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= base_url('assets/css/sikaslia.css') ?>">
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --brand-primary: #ea580c;
            --brand-hover: #c2410c;
            --brand-subtle: #fff7ed;
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-600: #475569;
            --slate-500: #64748b;
            --slate-400: #94a3b8;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50:  #f8fafc;
        }

        body.login-body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-main);
            background-color: var(--slate-50);
            background-image: 
                radial-gradient(at 0% 0%, rgba(234, 88, 12, 0.07) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(15, 118, 110, 0.05) 0px, transparent 50%);
            color: var(--slate-800);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 24px 16px;
            margin: auto;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--slate-200);
            box-shadow: 
                0 1px 3px rgba(15, 23, 42, 0.04),
                0 20px 35px -10px rgba(15, 23, 42, 0.08);
            padding: 36px 32px 28px;
            position: relative;
        }

        /* Brand & Header */
        .login-brand-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-badge-logo {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px -4px rgba(234, 88, 12, 0.35);
        }

        .brand-badge-logo svg {
            width: 28px;
            height: 28px;
            color: #ffffff;
            stroke-width: 2.2;
        }

        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--slate-900);
            letter-spacing: -0.02em;
            margin: 0 0 6px;
        }

        .login-subtitle {
            font-size: 13.5px;
            color: var(--slate-500);
            margin: 0 0 12px;
            font-weight: 400;
        }

        .umkm-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--slate-700);
        }

        .umkm-pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brand-primary);
        }

        /* Form elements */
        .form-item {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            display: flex;
            align-items: center;
            pointer-events: none;
            color: var(--slate-400);
            transition: color 0.15s ease;
        }

        .input-icon-left svg {
            width: 18px;
            height: 18px;
        }

        .input-field {
            width: 100%;
            height: 44px;
            padding: 0 42px 0 40px;
            border: 1.5px solid var(--slate-200);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--slate-800);
            background-color: #ffffff;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            outline: none;
            box-sizing: border-box;
        }

        .input-field::placeholder {
            color: var(--slate-400);
            font-weight: 400;
        }

        .input-field:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3.5px rgba(234, 88, 12, 0.14);
        }

        .input-field:focus ~ .input-icon-left {
            color: var(--brand-primary);
        }

        /* Password toggle button */
        .btn-toggle-pwd {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: var(--slate-400);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.15s ease;
        }

        .btn-toggle-pwd:hover {
            color: var(--slate-700);
        }

        .btn-toggle-pwd svg {
            width: 18px;
            height: 18px;
        }

        /* Submit Button */
        .btn-login {
            width: 100%;
            height: 46px;
            margin-top: 6px;
            background-color: var(--brand-primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);
        }

        .btn-login:hover {
            background-color: var(--brand-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login svg {
            width: 17px;
            height: 17px;
            transition: transform 0.2s ease;
        }

        .btn-login:hover svg {
            transform: translateX(2px);
        }

        /* Quick Account Switcher (Chips) */
        .quick-accounts-section {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--slate-100);
        }

        .quick-title {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--slate-400);
            margin-bottom: 10px;
            display: block;
            text-align: center;
        }

        .quick-chips-row {
            display: flex;
            gap: 8px;
        }

        .quick-chip {
            flex: 1;
            padding: 8px 10px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.15s ease;
            font-family: inherit;
        }

        .quick-chip:hover {
            background: var(--brand-subtle);
            border-color: #fed7aa;
        }

        .quick-chip-role {
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-800);
            display: block;
        }

        .quick-chip-desc {
            font-size: 10.5px;
            color: var(--slate-500);
            display: block;
            margin-top: 2px;
        }

        /* Footer status */
        .login-card-foot {
            margin-top: 20px;
            text-align: center;
            font-size: 11.5px;
            color: var(--slate-400);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #15803d;
            font-weight: 500;
        }

        .status-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #22c55e;
            box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2);
        }

        /* Alert Styling Overrides */
        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-width: 1px;
            border-style: solid;
        }

        .alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .alert-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: inherit;
            opacity: 0.6;
        }

        .alert-close:hover { 
            opacity: 1; 
        }
    </style>
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        
        <!-- Header & Logo -->
        <div class="login-brand-header">
            <div class="brand-badge-logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h1 class="login-title">SikasLia</h1>
            <p class="login-subtitle">Sistem Kasir Liawati</p>
        </div>

        <?= view('partials/flash') ?>

        <!-- Form Login -->
        <form action="<?= base_url('login') ?>" method="post" autocomplete="off" id="formLogin">
            <?= csrf_field() ?>
            <?= view('partials/honeypot') ?>

            <div class="form-item">
                <label for="username" class="form-label">Username</label>
                <div class="input-group-custom">
                    <input type="text" id="username" name="username" class="input-field"
                           value="<?= esc(old('username')) ?>" placeholder="Masukkan username" required autofocus>
                    <span class="input-icon-left">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div class="form-item">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group-custom">
                    <input type="password" id="password" name="password" class="input-field"
                           placeholder="Masukkan kata sandi" required>
                    <span class="input-icon-left">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </span>
                    <button type="button" class="btn-toggle-pwd" id="btnTogglePwd" title="Tampilkan sandi">
                        <svg id="iconEye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="iconEyeSlash" style="display:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login" id="btnSubmit">
                <span>Login</span>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Quick Fill Chips (Sangat praktis untuk demo dosen / pengujian) -->
        <div class="quick-accounts-section">
            <span class="quick-title">Pilih Akun Masuk (Demo)</span>
            <div class="quick-chips-row">
                <button type="button" class="quick-chip" onclick="isiAkun('admin', 'admin123')">
                    <span class="quick-chip-role"> Owner</span>
                    <span class="quick-chip-desc">Akses Penuh &amp; Laporan</span>
                </button>
                <button type="button" class="quick-chip" onclick="isiAkun('kasir', 'kasir123')">
                    <span class="quick-chip-role"> Kasir</span>
                    <span class="quick-chip-desc">Transaksi &amp; POS</span>
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    // Fitur toggle lihat password
    const btnTogglePwd = document.getElementById('btnTogglePwd');
    const pwdInput     = document.getElementById('password');
    const iconEye      = document.getElementById('iconEye');
    const iconEyeSlash = document.getElementById('iconEyeSlash');

    if (btnTogglePwd && pwdInput) {
        btnTogglePwd.addEventListener('click', function () {
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                iconEye.style.display = 'none';
                iconEyeSlash.style.display = 'block';
            } else {
                pwdInput.type = 'password';
                iconEye.style.display = 'block';
                iconEyeSlash.style.display = 'none';
            }
        });
    }

    // Fungsi isi otomatis akun untuk kemudahan demo sidang skripsi
    function isiAkun(user, pass) {
        const userInput = document.getElementById('username');
        const passInput = document.getElementById('password');
        userInput.value = user;
        passInput.value = pass;
        userInput.focus();
    }
</script>
</body>
</html>