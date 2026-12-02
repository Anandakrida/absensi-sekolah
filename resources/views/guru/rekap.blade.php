<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Rekap Absensi Guru</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        a {
            text-decoration: none;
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
            transition: .2s;
            font-family: 'Poppins', sans-serif;
        }

        .logout:hover {
            background: #dc2626;
            border-color: #dc2626;
        }

        /* MAIN */
        .container {
            width: 92%;
            max-width: 1400px;
            margin: 35px auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: 700;
            color: #172554;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .filter-form {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
            min-width: 180px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
        }

        input, select, textarea {
            font-family: 'Poppins', sans-serif;
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        button, .btn {
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fafcff;
        }

        .edit-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 180px;
        }

        .edit-form select {
            min-width: 150px;
        }

        .edit-form textarea {
            min-width: 180px;
            min-height: 65px;
            resize: vertical;
        }

        .btn-save {
            background: #16a34a;
            color: white;
            padding: 9px 12px;
        }

        .btn-save:hover {
            background: #15803d;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-hadir {
            background: #dcfce7;
            color: #166534;
        }

        .status-terlambat {
            background: #fef3c7;
            color: #92400e;
        }

        .status-izin {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-sakit {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .status-alpha {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav > div:first-child {
            margin-bottom: 12px;
            font-size: 12px;
            color: #64748b;
        }

        .pagination nav span,
        .pagination nav a {
            display: inline-block;
            padding: 7px 12px;
            margin: 2px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination nav a {
            background: #e2e8f0;
            color: #334155;
        }

        .pagination nav span {
            background: #2563eb;
            color: white;
        }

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

            .container {
                margin: 25px auto;
            }
        }

        @media (max-width: 600px) {
            .brand h2 {
                font-size: 16px;
            }

            .container {
                width: 95%;
                margin: 20px auto;
            }

            .card {
                padding: 17px;
            }

            .header h1 {
                font-size: 22px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group {
                width: 100%;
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
            <a href="{{ route('guru.dashboard') }}">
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

            <a href="{{ route('guru.rekap') }}" class="active">
                Rekap Absensi
            </a>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </div>

    <div class="container">

        <div class="header">
            <h1>Rekap Absensi Siswa</h1>
            <p>Lihat dan kelola status kehadiran seluruh siswa.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FILTER TANGGAL DAN KELAS --}}
        <div class="card">

            <form action="{{ route('guru.rekap') }}" method="GET" class="filter-form">

                <div class="form-group">
                    <label for="tanggal">Tanggal Absensi</label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ $tanggal }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <select name="kelas" id="kelas">
                        <option value="">Semua Kelas</option>

                        @foreach($kelas as $k)
                            <option
                                value="{{ $k->id }}"
                                {{ (string) $kelasId === (string) $k->id ? 'selected' : '' }}
                            >
                                {{ $k->class_name }}
                                @if(!empty($k->major))
                                    - {{ $k->major }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Tampilkan
                </button>

                <a href="{{ route('guru.rekap') }}" class="btn btn-secondary">
                    Reset
                </a>

            </form>

        </div>

        {{-- TABEL REKAP --}}
        <div class="card">

            <h3 style="font-size: 17px; margin-bottom: 18px;">
                Data Kehadiran Siswa
            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Status Saat Ini</th>
                            <th>Waktu Absen</th>
                            <th>Metode</th>
                            <th>Ubah Status dan Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($rekap as $index => $data)

                            @php
                                $status = $data->attendance_status ?? 'alpha';

                                $statusClass = [
                                    'hadir' => 'status-hadir',
                                    'terlambat' => 'status-terlambat',
                                    'izin' => 'status-izin',
                                    'sakit' => 'status-sakit',
                                    'alpha' => 'status-alpha',
                                ][$status] ?? 'status-alpha';
                            @endphp

                            <tr>

                                <td>
                                    {{ $rekap->firstItem() + $index }}
                                </td>

                                <td>
                                    <strong>{{ $data->name }}</strong>
                                </td>

                                <td>
                                    {{ $data->nis ?? '-' }}
                                </td>

                                <td>
                                    {{ $data->class_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $data->major ?? '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $data->check_in_time
                                        ? \Carbon\Carbon::parse($data->check_in_time)->format('H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $data->attendance_method
                                        ? ucfirst(str_replace('_', ' ', $data->attendance_method))
                                        : 'Manual / Belum Absen' }}
                                </td>

                                <td>

                                    <form
                                        action="{{ route('guru.rekap.update', $data->student_id) }}"
                                        method="POST"
                                        class="edit-form"
                                    >

                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="tanggal_filter"
                                            value="{{ $tanggal }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="kelas_filter"
                                            value="{{ $kelasId }}"
                                        >

                                        <select name="attendance_status" required>

                                            <option value="hadir" {{ $status == 'hadir' ? 'selected' : '' }}>
                                                Hadir
                                            </option>

                                            <option value="terlambat" {{ $status == 'terlambat' ? 'selected' : '' }}>
                                                Terlambat
                                            </option>

                                            <option value="izin" {{ $status == 'izin' ? 'selected' : '' }}>
                                                Izin
                                            </option>

                                            <option value="sakit" {{ $status == 'sakit' ? 'selected' : '' }}>
                                                Sakit
                                            </option>

                                            <option value="alpha" {{ $status == 'alpha' ? 'selected' : '' }}>
                                                Alpha
                                            </option>

                                        </select>

                                        <textarea
                                            name="keterangan"
                                            placeholder="Keterangan (opsional)"
                                        >{{ $data->keterangan }}</textarea>

                                        <button type="submit" class="btn-save">
                                            Simpan Perubahan
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    Tidak ada data siswa untuk ditampilkan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="pagination">
                {{ $rekap->withQueryString()->links() }}
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <p>© {{ date('Y') }} Sistem Absensi Sekolah</p>
            <p>Panel Guru</p>
        </div>

    </div>

</body>
</html>
