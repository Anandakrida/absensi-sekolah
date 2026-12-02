<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v=2">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">🏫</div>
            <div>
                <h2>ABSENSI</h2>
                <small>School Management</small>
            </div>
        </div>

        <div class="sidebar-menu">

            <p class="menu-label">MENU UTAMA</p>

            <a href="{{ route('admin.dashboard') }}" class="active">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.students') }}">
                <span class="menu-icon">👨‍🎓</span>
                <span>Data Siswa</span>
            </a>

            <a href="{{ route('admin.teachers') }}">
                <span class="menu-icon">👨‍🏫</span>
                <span>Data Guru</span>
            </a>

            <a href="{{ route('admin.classes') }}">
                <span class="menu-icon">🏫</span>
                <span>Data Kelas</span>
            </a>

            <p class="menu-label">KEHADIRAN</p>

            <a href="{{ route('admin.attendances') }}">
                <span class="menu-icon">📋</span>
                <span>Data Absensi</span>
            </a>

            <a href="{{ route('admin.morning-attendance') }}">
                <span class="menu-icon">🌅</span>
                <span>Pengaturan Absensi Pagi</span>
            </a>

            <a href="{{ route('admin.locations') }}">
                <span class="menu-icon">📍</span>
                <span>Lokasi Sekolah</span>
            </a>

            <a href="{{ route('admin.reports') }}">
                <span class="menu-icon">📊</span>
                <span>Laporan</span>
            </a>

            <p class="menu-label">PENGELOLAAN</p>

            <a href="{{ route('admin.accounts') }}">
                <span class="menu-icon">👤</span>
                <span>Manajemen Akun</span>
            </a>

        </div>

        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <span>↪</span> Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="content">

        <!-- HEADER -->
        <header class="header">

            <div>
                <span class="header-label">HALAMAN ADMINISTRATOR</span>

                <h1>Dashboard</h1>

                <p>
                    Selamat datang kembali,
                    <strong>{{ Auth::user()->name }}</strong>!
                </p>
            </div>

            <div class="header-right">
                <div class="admin-badge">
                    <span class="status-dot"></span>
                    Administrator
                </div>
            </div>

        </header>

        <!-- SAMBUTAN -->
        <section class="welcome-banner">

            <div class="welcome-text">
                <span>ADMINISTRATOR PANEL</span>

                <h2>Selamat Datang di Sistem Absensi Sekolah</h2>

                <p>
                    Kelola seluruh data sekolah dan pantau aktivitas
                    kehadiran melalui satu dashboard.
                </p>
            </div>

            <div class="welcome-illustration">
                🏫
            </div>

        </section>

        <!-- STATISTIK -->
        <section class="section-statistics">

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Data</h2>
                    <p>Informasi jumlah data yang terdaftar dalam sistem.</p>
                </div>
            </div>

            <div class="cards">

                <div class="card stat-card student-card">

                    <div class="stat-top">
                        <div class="stat-icon">👨‍🎓</div>
                        <span class="stat-category">SISWA</span>
                    </div>

                    <h3>Total Siswa</h3>

                    <h1>
                        {{ \Illuminate\Support\Facades\DB::table('students')->count() }}
                    </h1>

                    <p>Jumlah seluruh siswa terdaftar</p>

                </div>

                <div class="card stat-card teacher-card">

                    <div class="stat-top">
                        <div class="stat-icon">👨‍🏫</div>
                        <span class="stat-category">GURU</span>
                    </div>

                    <h3>Total Guru</h3>

                    <h1>
                        {{ \Illuminate\Support\Facades\DB::table('teachers')->count() }}
                    </h1>

                    <p>Jumlah seluruh guru terdaftar</p>

                </div>

                <div class="card stat-card class-card">

                    <div class="stat-top">
                        <div class="stat-icon">🏫</div>
                        <span class="stat-category">KELAS</span>
                    </div>

                    <h3>Total Kelas</h3>

                    <h1>
                        {{ \Illuminate\Support\Facades\DB::table('classes')->count() }}
                    </h1>

                    <p>Jumlah kelas yang tersedia</p>

                </div>

            </div>

        </section>

        <!-- INFORMASI SISTEM -->
        <section class="card dashboard-info">

            <div class="info-icon">ℹ️</div>

            <div>
                <h3>Informasi Sistem</h3>

                <p>
                    Selamat datang di Sistem Informasi Absensi Sekolah.
                    Melalui dashboard ini, administrator dapat mengelola
                    data siswa, guru, kelas, absensi, pengaturan absensi pagi,
                    lokasi sekolah, laporan, dan manajemen akun.
                </p>
            </div>

        </section>

        <footer class="dashboard-footer">
            Sistem Informasi Absensi Sekolah &copy; 2026
        </footer>

    </main>

</body>
</html>
