<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Pagi - Guru</title>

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
            white-space: nowrap;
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
        }

        .logout:hover {
            background: #dc2626;
        }

        .main-content {
            max-width: 1400px;
            margin: auto;
            padding: 35px 6%;
        }

        .page-header {
            background: linear-gradient(120deg, #102a56, #1d4ed8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #dbeafe;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-card h2 {
            color: #102a56;
            font-size: 29px;
            margin-top: 8px;
        }

        .filter-card,
        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .filter-card {
            padding: 22px;
        }

        .filter-card h3 {
            color: #102a56;
            font-size: 16px;
            margin-bottom: 16px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1.5fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #334155;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 16px;
            border-radius: 8px;
            background: #1d4ed8;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
        }

        .btn:hover {
            background: #1e40af;
        }

        .btn-reset {
            background: #64748b;
        }

        .btn-reset:hover {
            background: #475569;
        }

        .table-heading {
            padding: 20px 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-heading h3 {
            color: #102a56;
            font-size: 17px;
        }

        .table-heading p {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            padding: 15px;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 15px;
            border-top: 1px solid #edf0f5;
            color: #475569;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .hadir {
            background: #dcfce7;
            color: #15803d;
        }

        .terlambat {
            background: #ffedd5;
            color: #c2410c;
        }

        .izin {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .sakit {
            background: #ede9fe;
            color: #6d28d9;
        }

        .alpha {
            background: #fee2e2;
            color: #b91c1c;
        }

        .photo-link {
            display: inline-block;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 12px;
        }

        .photo-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }

        .pagination {
            padding: 18px 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            font-size: 12px;
            color: #334155;
            margin: 2px;
        }

        .pagination [aria-current="page"] span {
            background: #1d4ed8;
            color: white;
            border-color: #1d4ed8;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
        }

        @media (max-width: 1000px) {
            .navbar {
                padding: 15px 4%;
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
            }

            .main-content {
                padding: 25px 4%;
            }

            .filter-form {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .page-header {
                padding: 23px 20px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .brand h2 {
                font-size: 16px;
            }

            .nav-menu a {
                font-size: 12px;
                padding: 9px 12px;
            }
        }
    </style>
</head>

<body>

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
            <a href="{{ route('guru.dashboard') }}">Dashboard</a>
            <a href="{{ route('guru.sessions') }}">Kelola Sesi</a>
            <a href="{{ route('guru.qr') }}">QR Absensi</a>
            <a href="{{ route('guru.absen-pagi') }}" class="active">Absen Pagi</a>
            <a href="{{ route('guru.rekap') }}">Rekap Absensi</a>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </div>

    <main class="main-content">

        {{-- HEADER --}}
        <div class="page-header">
            <h1>🌅 Absensi Pagi Siswa</h1>
            <p>
                Pantau kehadiran pagi siswa berdasarkan tanggal dan kelas.
            </p>
        </div>

        {{-- STATISTIK --}}
        <div class="stats">

            <div class="stat-card">
                <p>Total Siswa</p>
                <h2>{{ $totalSiswa }}</h2>
            </div>

            <div class="stat-card">
                <p>Sudah Absen</p>
                <h2>{{ $totalHadir }}</h2>
            </div>

            <div class="stat-card">
                <p>Belum Absen</p>
                <h2>{{ $belumAbsen }}</h2>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="filter-card">

            <h3>Filter Absensi Pagi</h3>

            <form action="{{ route('guru.absen-pagi') }}" method="GET" class="filter-form">

                <div class="form-group">
                    <label>Tanggal</label>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ $tanggal }}"
                    >
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas">
                        <option value="">Semua Kelas</option>

                        @foreach($kelas as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}
                            >
                                {{ $item->class_name }} {{ $item->major ? '- '.$item->major : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Cari Siswa</label>
                    <input
                        type="text"
                        name="search"
                        placeholder="Masukkan nama atau NIS..."
                        value="{{ $search }}"
                    >
                </div>

                <button type="submit" class="btn">Tampilkan</button>

                <a href="{{ route('guru.absen-pagi') }}" class="btn btn-reset">
                    Reset
                </a>

            </form>

        </div>

        {{-- TABEL --}}
        <div class="table-card">

            <div class="table-heading">
                <h3>Data Kehadiran Pagi</h3>
                <p>
                    Tanggal:
                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                </p>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Waktu Absen</th>
                            <th>Status</th>
                            <th>Foto Bukti</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($absensi as $index => $item)

                            @php
                                $status = $item->attendance_status ?? 'alpha';

                                $statusLabel = [
                                    'hadir' => 'Hadir',
                                    'terlambat' => 'Terlambat',
                                    'izin' => 'Izin',
                                    'sakit' => 'Sakit',
                                    'alpha' => 'Belum Absen',
                                ][$status] ?? ucfirst($status);

                                $statusClass = in_array($status, [
                                    'hadir',
                                    'terlambat',
                                    'izin',
                                    'sakit',
                                    'alpha'
                                ]) ? $status : 'alpha';
                            @endphp

                            <tr>
                                <td>{{ $absensi->firstItem() + $index }}</td>

                                <td>
                                    <strong>{{ $item->name }}</strong>
                                </td>

                                <td>{{ $item->nis ?? '-' }}</td>

                                <td>
                                    {{ $item->class_name ?? '-' }}
                                    {{ $item->major ? '- '.$item->major : '' }}
                                </td>

                                <td>
                                    @if($item->check_in_time)
                                        {{ \Carbon\Carbon::parse($item->check_in_time)->format('H:i:s') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->photo_path)
                                        <a
                                            href="{{ asset('storage/' . $item->photo_path) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="photo-link"
                                        >
                                            Lihat Foto
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty-state">
                                    Tidak ada data siswa yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $absensi->links() }}
            </div>

        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Sistem Absensi Sekolah</p>
            <p>Panel Guru</p>
        </div>

    </main>

</body>
</html>
