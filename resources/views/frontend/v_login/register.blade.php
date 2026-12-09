<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | BSI CYBER STORE</title>

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/icon_univ_bsi.png') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #fff5ef;
    }

    .login-shell {
        min-height: 100vh;
        display: flex;
    }

    /* Panel kiri */
    .brand-panel {
        flex: 1 1 46%;
        position: relative;
        background: linear-gradient(155deg,
                #ff7a3d 0%,
                #f2541c 55%,
                #d63c0e 100%);
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 64px;
        overflow: hidden;
    }

    .brand-panel::before,
    .brand-panel::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
    }

    .brand-panel::before {
        width: 340px;
        height: 340px;
        top: -120px;
        right: -100px;
    }

    .brand-panel::after {
        width: 220px;
        height: 220px;
        bottom: -80px;
        left: -60px;
    }

    .brand-logo {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        margin-bottom: 32px;
        position: relative;
        z-index: 1;
    }

    .brand-panel h1 {
        font-size: 2.3rem;
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 18px;
        position: relative;
        z-index: 1;
        max-width: 420px;
    }

    .brand-panel p {
        font-size: 1.02rem;
        opacity: 0.92;
        max-width: 380px;
        position: relative;
        z-index: 1;
    }

    .brand-perks {
        position: relative;
        z-index: 1;
        margin-top: 40px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .brand-perks .perk {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .brand-perks .icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .brand-perks .txt strong {
        display: block;
        font-size: 0.98rem;
    }

    .brand-perks .txt small {
        opacity: 0.85;
        font-size: 0.8rem;
    }

    /* Panel kanan */
    .form-panel {
        flex: 1 1 54%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        opacity: 0;
        transform: translateY(18px);
        animation: card-in 0.55s ease forwards;
    }

    @keyframes card-in {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-card h2 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #26201c;
        margin-bottom: 6px;
    }

    .login-card .sub {
        color: #8a8078;
        margin-bottom: 26px;
        font-size: 0.95rem;
    }

    label.field-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #52483f;
        margin-bottom: 6px;
    }

    .field-wrap {
        position: relative;
        margin-bottom: 16px;
    }

    .field-wrap i.leading {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #c9beb3;
        font-size: 0.95rem;
    }

    .field-wrap input {
        width: 100%;
        padding: 12px 14px 12px 40px;
        border: 1.5px solid #eee1d8;
        border-radius: 10px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.15s ease;
    }

    .field-wrap input:focus {
        border-color: #f2541c;
    }

    .field-wrap .toggle-eye {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #c9beb3;
        font-size: 0.9rem;
    }

    .field-error {
        color: #e0392b;
        font-size: 0.8rem;
        margin-top: 4px;
        display: block;
    }

    .field-hint {
        color: #a89c90;
        font-size: 0.78rem;
        margin-top: 4px;
        display: block;
    }

    .btn-submit {
        width: 100%;
        padding: 13px 16px;
        border: none;
        border-radius: 10px;
        background: #f2541c;
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 8px;
        transition: background 0.15s ease,
            transform 0.15s ease;
    }

    .btn-submit:hover {
        background: #d8430f;
        transform: translateY(-1px);
    }

    .alert-box {
        background: #fde8e4;
        color: #b3271b;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.88rem;
        margin-bottom: 18px;
    }

    .alert-box ul {
        margin: 0;
        padding-left: 18px;
    }

    .foot-link {
        text-align: center;
        margin-top: 24px;
        font-size: 0.9rem;
        color: #8a8078;
    }

    .foot-link a {
        color: #f2541c;
        font-weight: 700;
        text-decoration: none;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #8a8078;
        text-decoration: none;
        font-size: 0.85rem;
        margin-bottom: 20px;
    }

    .back-link:hover {
        color: #f2541c;
    }

    /* Responsif */
    @media (max-width: 860px) {
        .brand-panel {
            display: none;
        }

        .form-panel {
            flex: 1 1 100%;
        }
    }

    /* Perbaikan tampilan mobile */
    @media (max-width: 767.98px) {
        .login-card {
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            padding-bottom: 30px !important;
        }

        .foot-link {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative !important;
            margin: 22px 0 10px !important;
            text-align: center !important;
            z-index: 20 !important;
        }

        .foot-link a {
            display: inline-block !important;
            color: #f2541c !important;
            font-weight: 700 !important;
            text-decoration: underline !important;
        }
    }
    
        /* Tombol pindah Login dan Register */
        .account-switch {
            text-align: center;
            margin-top: 22px;
            margin-bottom: 15px;
            color: #8a8078;
            font-size: 0.9rem;
        }

        .btn-account-switch {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 13px 16px;
            margin-top: 12px;
            border: 1.5px solid #f2541c;
            border-radius: 10px;
            background: #fff;
            color: #f2541c;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-account-switch:hover {
            background: #f2541c;
            color: #fff;
            transform: translateY(-1px);
        }
</style>
</head>

<body>
    <div class="login-shell">

        <!-- Panel brand -->
        <div class="brand-panel">
            <img src="{{ asset('image/logo.png') }}" alt="Logo BSI" class="brand-logo">

            <h1>Gabung sekarang,<br>belanja jadi lebih mudah.</h1>

            <p>
                Buat akun customer buat nikmatin belanja lebih cepat,
                pantau pesanan, dan dapetin penawaran spesial di BSI Cyber Store.
            </p>

            <div class="brand-perks">

                <div class="perk">
                    <div class="icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <div class="txt">
                        <strong>Checkout Kilat</strong>
                        <small>Data kamu tersimpan, belanja tanpa ribet</small>
                    </div>
                </div>

                <div class="perk">
                    <div class="icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>

                    <div class="txt">
                        <strong>Lacak Pesanan</strong>
                        <small>Pantau status kirim kapan aja</small>
                    </div>
                </div>

                <div class="perk">
                    <div class="icon">
                        <i class="fa-solid fa-tags"></i>
                    </div>

                    <div class="txt">
                        <strong>Promo Eksklusif</strong>
                        <small>Penawaran khusus buat member</small>
                    </div>
                </div>

            </div>
        </div>

        <!-- Form register -->
        <div class="form-panel">
            <div class="login-card">

                <a href="{{ route('beranda') }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Beranda
                </a>

                <h2>Daftar Akun Customer</h2>

                <p class="sub">
                    Sudah punya akun? Langsung login aja.
                </p>

                @if ($errors->any())
                <div class="alert-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('customer.proses-register') }}" method="POST">
                    @csrf

                    <div class="field-wrap">
                        <label class="field-label">Nama Lengkap</label>

                        <i class="fa-regular fa-user leading"></i>

                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap kamu">
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Email</label>

                        <i class="fa-regular fa-envelope leading"></i>

                        <input type="text" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">No. Handphone</label>

                        <i class="fa-solid fa-phone leading"></i>

                        <input type="text" name="hp" value="{{ old('hp') }}" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Password</label>

                        <i class="fa-solid fa-lock leading"></i>

                        <input type="password" name="password" id="password_field" placeholder="Buat password">

                        <i class="fa-solid fa-eye toggle-eye" onclick="togglePw('password_field', this)">
                        </i>

                        <span class="field-hint">
                            Min. 4 karakter, kombinasi huruf besar, kecil, angka & simbol
                        </span>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">Konfirmasi Password</label>

                        <i class="fa-solid fa-lock leading"></i>

                        <input type="password" name="password_confirmation" id="password_confirm_field"
                            placeholder="Ulangi password">

                        <i class="fa-solid fa-eye toggle-eye" onclick="togglePw('password_confirm_field', this)">
                        </i>
                    </div>

                    <button type="submit" class="btn-submit">
                        Daftar Sekarang
                    </button>
                </form>

<div class="account-switch">
    Sudah punya akun?
    <a href="{{ route('customer.login') }}" class="btn-account-switch">
        <i class="fa-solid fa-right-to-bracket"></i>
        &nbsp; Login Customer
    </a>
</div>

                

            </div>
        </div>

    </div>

    <script>
    function togglePw(fieldId, icon) {
        const field = document.getElementById(fieldId);

        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>

    <script src="{{ asset('js/scroll-reveal.js') }}"></script>
</body>

</html>

