
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('judul', 'Login - Absensi Sekolah')</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('css')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* PANEL KIRI */

        .login-left {
            width: 50%;
            background: linear-gradient(145deg, #0f172a, #123c70, #1764a5);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 65px;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            top: -120px;
            right: -100px;
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            bottom: -100px;
            left: -80px;
        }

        .left-content {
            max-width: 490px;
            position: relative;
            z-index: 1;
        }

        .school-icon {
            width: 75px;
            height: 75px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin-bottom: 35px;
        }

        .left-content h1 {
            font-size: 35px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .left-content > p {
            color: #dbeafe;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 35px;
        }

        .feature {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 22px;
            color: #eff6ff;
            font-size: 14px;
            line-height: 1.7;
        }

        .feature i {
            font-style: normal;
            width: 25px;
            height: 25px;
            min-width: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.17);
            color: #86efac;
            border-radius: 50%;
            font-weight: bold;
        }

        .left-label {
            display: inline-block;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.15);
            color: #dbeafe;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        /* PANEL KANAN */

        .login-right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #f8fafc;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 42px;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(15,23,42,.07);
            border: 1px solid #e8edf4;
        }

        .mobile-icon {
            display: none;
            font-size: 38px;
            text-align: center;
            margin-bottom: 20px;
        }

        .login-heading {
            margin-bottom: 30px;
        }

        .login-heading h2 {
            color: #0f172a;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .login-heading p {
            color: #64748b;
            font-size: 14px;
        }

        /* FORM */

        .login-box form {
            width: 100%;
        }

        .login-box label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .login-box input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe3ed;
            border-radius: 11px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .login-box input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .login-box input::placeholder {
            color: #94a3b8;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 17px;
            padding: 5px;
        }

        /* TOMBOL */

        .login-box button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 11px;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .login-box button[type="submit"]:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(37,99,235,.2);
        }

        /* ALERT */

        .alert {
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* FOOTER */

        .login-footer {
            text-align: center;
            border-top: 1px solid #edf0f5;
            margin-top: 30px;
            padding-top: 20px;
            color: #94a3b8;
            font-size: 12px;
        }

        .login-footer span {
            display: block;
            margin-top: 5px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .login-left {
                padding: 35px;
            }

            .login-right {
                padding: 25px;
            }

            .login-box {
                padding: 30px;
            }

            .left-content h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 700px) {
            .login-container {
                flex-direction: column;
                justify-content: center;
                padding: 25px 16px;
                background: linear-gradient(145deg, #123c70, #2563eb);
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                background: transparent;
                padding: 0;
            }

            .login-box {
                max-width: 440px;
                padding: 30px 24px;
                border-radius: 20px;
            }

            .mobile-icon {
                display: block;
            }

            .login-heading {
                text-align: center;
            }

            .login-heading h2 {
                font-size: 23px;
            }
        }

        @media (max-width: 380px) {
            .login-box {
                padding: 25px 19px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <aside class="login-left">
        <div class="left-content">

            <div class="school-icon" aria-hidden="true">🏫</div>

            <span class="left-label">SISTEM INFORMASI SEKOLAH</span>

            <h1>ABSENSI SEKOLAH</h1>

            <p>
                Kelola kehadiran siswa dan guru secara terstruktur,
                cepat, dan transparan dalam satu sistem terpadu.
            </p>

            <div class="feature">
                <i aria-hidden="true">✓</i>
                <span>Pencatatan kehadiran real-time untuk admin, guru, dan siswa</span>
            </div>

            <div class="feature">
                <i aria-hidden="true">✓</i>
                <span>Riwayat absensi dan rekap laporan yang rapi</span>
            </div>

            <div class="feature">
                <i aria-hidden="true">✓</i>
                <span>Akses aman sesuai peran akun masing-masing</span>
            </div>

        </div>
    </aside>

    <main class="login-right">

        <div class="login-box">

            <div class="mobile-icon" aria-hidden="true">🏫</div>

            <div class="login-heading">
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk menggunakan akun yang sudah terdaftar.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('konten')

            <footer class="login-footer">
                <p>Sistem Informasi Absensi Sekolah</p>
                <span>&copy; 2026</span>
            </footer>

        </div>

    </main>

</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const box = btn.closest('.input-box');

            const input = box
                ? box.querySelector('input[type="password"], input[type="text"]')
                : null;

            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';

            input.setAttribute(
                'type',
                isPassword ? 'text' : 'password'
            );

            btn.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            btn.textContent = isPassword ? '🙈' : '👁';
        });
    });
</script>

</body>
</html>
