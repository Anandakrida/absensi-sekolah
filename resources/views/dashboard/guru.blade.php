
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Guru</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f6fb;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 100%;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            background: #102a56;
            color: white;
            min-height: 76px;
            padding: 0 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 3px 15px rgba(15, 35, 70, .15);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand h2 {
            font-size: 19px;
            font-weight: 700;
        }

        .brand small {
            display: block;
            color: #cbd5e1;
            font-size: 11px;
            margin-top: 3px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-menu a {
            color: #dbeafe;
            padding: 11px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #2563eb;
            color: white;
        }

        .logout {
            border: 1px solid rgba(255,255,255,.3);
            background: transparent;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #dc2626;
            border-color: #dc2626;
        }

        /* MAIN */
        .main-content {
            max-width: 1400px;
            margin: auto;
            padding: 35px 6%;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #102a56, #1d4ed8);
            color: white;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 8px 25px rgba(37, 99, 235, .15);
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #dbeafe;
            font-size: 14px;
        }

        .welcome-badge {
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.2);
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 13px;
            white-space: nowrap;
        }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert p {
            margin: 4px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* SECTION */
        .section {
            margin-bottom: 35px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            gap: 10px;
        }

        .section-heading h2 {
            font-size: 19px;
            color: #102a56;
        }

        .section-heading p {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .blue {
            background: #dbeafe;
        }

        .purple {
            background: #ede9fe;
        }

        .green {
            background: #dcfce7;
        }

        .orange {
            background: #ffedd5;
        }

        .stat-card h3 {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        .stat-card h1 {
            font-size: 30px;
            color: #102a56;
            margin-top: 5px;
        }

        /* MENU */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .menu-card {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 24px;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            transition: .2s;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
        }

        .menu-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 16px;
        }

        .menu-card h3 {
            color: #102a56;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .menu-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 18px;
            flex: 1;
        }

        .btn-primary {
            display: inline-block;
            background: #1d4ed8;
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        .coming-soon {
            display: inline-block;
            background: #f1f5f9;
            color: #64748b;
            padding: 9px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 15px 18px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 15px 18px;
            border-top: 1px solid #edf0f5;
            font-size: 13px;
            color: #475569;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-closed {
            background: #fee2e2;
            color: #b91c1c;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
        }

        /* CLASS CARD */
        .class-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 18px;
            overflow: hidden;
        }

        .class-header {
            padding: 19px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .class-header h3 {
            color: #102a56;
            font-size: 15px;
        }

        .class-count {
            color: #1d4ed8;
            background: #dbeafe;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                padding: 15px 4%;
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                padding-bottom: 3px;
            }

            .main-content {
                padding: 25px 4%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .brand h2 {
                font-size: 16px;
            }

            .welcome {
                padding: 25px 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .welcome-badge {
                white-space: normal;
            }

            .stats-grid,
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 19px;
            }

            .section-heading h2 {
                font-size: 17px;
            }

            .nav-menu a {
                white-space: nowrap;
                font-size: 12px;
                padding: 9px 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- NAVBAR --}}
    <div class="navbar">

        <div class="brand">
            <div class="brand-icon">📚</div>
            <div>
                <h2>Absensi Sekolah</h2>
                <small>Panel Guru</small>
            </div>
        </div>

        <div class="nav-menu">
            <a href="{{ route('guru.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('guru.sessions') }}">
                Kelola Sesi
            </a>

            <a href="{{ route('guru.qr') }}">
                QR Absensi
            </a>

            <a href="{{ route('guru.absen-pagi') }}">
                Absen Pagi
            </a>

            <a href="{{ route('guru.rekap') }}">
                Rekap Absensi
            </a>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </div>

    <main class="main-content">

        {{-- WELCOME --}}
        <div class="welcome">
            <div>
                <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p>Kelola kegiatan dan pantau kehadiran siswa melalui dashboard guru.</p>
            </div>

            <div class="welcome-badge">
                👨‍🏫 Panel Pengelolaan Guru
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- RINGKASAN --}}
        <section class="section">

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Dashboard</h2>
                    <p>Informasi singkat pengelolaan absensi sekolah.</p>
                </div>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <h3>Total Siswa</h3>
                        <div class="stat-icon blue">👨‍🎓</div>
                    </div>
                    <h1>{{ $totalSiswa ?? 0 }}</h1>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <h3>Total Kelas</h3>
                        <div class="stat-icon purple">🏫</div>
                    </div>
                    <h1>{{ $totalKelas ?? 0 }}</h1>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <h3>Total Sesi</h3>
                        <div class="stat-icon orange">📋</div>
                    </div>
                    <h1>{{ $totalSesi ?? 0 }}</h1>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <h3>Sesi Aktif</h3>
                        <div class="stat-icon green">🟢</div>
                    </div>
                    <h1>{{ $sesiAktif ?? 0 }}</h1>
                </div>

            </div>
        </section>

        {{-- MENU GURU --}}
        <section class="section">

            <div class="section-heading">
                <div>
                    <h2>Menu Pengelolaan</h2>
                    <p>Pilih menu untuk menjalankan kegiatan absensi.</p>
                </div>
            </div>

            <div class="menu-grid">

                <div class="menu-card">
                    <div class="menu-icon">📱</div>
                    <h3>QR Absensi</h3>
                    <p>
                        Buat dan tampilkan QR Code untuk digunakan siswa
                        saat melakukan absensi. QR memiliki masa berlaku
                        selama 2 menit.
                    </p>
                    <a href="{{ route('guru.qr') }}" class="btn-primary">
                        Buka QR Absensi →
                    </a>
                </div>

                <div class="menu-card">
                    <div class="menu-icon">🗓️</div>
                    <h3>Kelola Sesi Absensi</h3>
                    <p>
                        Buat sesi absensi baru, tentukan kelas dan lokasi,
                        atur waktu pelaksanaan, serta tutup sesi absensi.
                    </p>
                    <a href="{{ route('guru.sessions') }}" class="btn-primary">
                        Kelola Sesi →
                    </a>
                </div>

                <div class="menu-card">
                    <div class="menu-icon">🌅</div>
                    <h3>Absensi Pagi</h3>
                    <p>
                        Pantau informasi kehadiran siswa pada kegiatan
                        absensi pagi sekolah, lihat waktu absensi,
                        status kehadiran, dan foto bukti absensi.
                    </p>
                    <a href="{{ route('guru.absen-pagi') }}" class="btn-primary">
                        Lihat Absen Pagi →
                    </a>
                </div>

                <div class="menu-card">
                    <div class="menu-icon">📊</div>
                    <h3>Rekap Absensi</h3>
                    <p>
                        Lihat rangkuman kehadiran siswa berdasarkan
                        tanggal, kelas, dan status kehadiran.
                        Guru juga dapat mengubah status serta keterangan absensi.
                    </p>
                    <a href="{{ route('guru.rekap') }}" class="btn-primary">
                        Buka Rekap Absensi →
                    </a>
                </div>

            </div>
        </section>

        {{-- SESI TERBARU --}}
        <section class="section">

            <div class="section-heading">
                <div>
                    <h2>Sesi Absensi Terbaru</h2>
                    <p>Daftar sesi absensi yang telah dibuat.</p>
                </div>

                <a href="{{ route('guru.sessions') }}" class="btn-primary">
                    Lihat Semua →
                </a>
            </div>

            <div class="table-card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Sesi</th>
                                <th>Kelas</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($sessions as $index => $session)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $session->session_name }}</td>
                                    <td>{{ $session->class_name ?? 'Semua kelas' }}</td>

                                    <td>
                                        {{ date('d-m-Y H:i', strtotime($session->start_time)) }}
                                    </td>

                                    <td>
                                        {{ date('d-m-Y H:i', strtotime($session->end_time)) }}
                                    </td>

                                    <td>
                                        @if($session->is_active && strtotime($session->end_time) >= time())
                                            <span class="status-active">Aktif</span>
                                        @else
                                            <span class="status-closed">Ditutup</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        Belum ada sesi absensi yang dibuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

        {{-- DATA SISWA PER KELAS --}}
        <section class="section">

            <div class="section-heading">
                <div>
                    <h2>Data Siswa Per Kelas</h2>
                    <p>Informasi siswa berdasarkan kelas masing-masing.</p>
                </div>
            </div>

            @forelse($kelas as $item)

                <div class="class-card">

                    <div class="class-header">
                        <h3>
                            🏫 {{ $item->class_name }}
                            @if($item->major)
                                - {{ $item->major }}
                            @endif
                        </h3>

                        <span class="class-count">
                            {{ $item->total_siswa }} Siswa
                        </span>
                    </div>

                    <div class="table-wrapper">

                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                </tr>
                            </thead>

                            <tbody>

                                @php
                                    $daftarSiswa = $siswa
                                        ->where('class_id', $item->id)
                                        ->values();
                                @endphp

                                @forelse($daftarSiswa as $index => $murid)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $murid->name ?? 'Nama belum tersedia' }}</td>
                                        <td>{{ $murid->nis ?? '-' }}</td>
                                        <td>{{ $item->class_name }}</td>
                                        <td>{{ $item->major ?? '-' }}</td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="empty-state">
                                            Belum ada siswa di kelas ini.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                    </div>
                </div>

            @empty

                <div class="table-card empty-state">
                    Belum ada data kelas dari admin.
                </div>

            @endforelse

        </section>

        {{-- FOOTER --}}
        <div class="footer">
            <p>© {{ date('Y') }} Sistem Absensi Sekolah</p>
            <p>Panel Guru</p>
        </div>

    </main>
</div>

</body>
</html>
