<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sesi Absensi Guru</title>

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
        }

        .logout:hover {
            background: #dc2626;
            border-color: #dc2626;
        }

        /* MAIN CONTENT */
        .main-content {
            max-width: 1400px;
            margin: auto;
            padding: 35px 6%;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h2 {
            color: #1e3a8a;
            margin-top: 0;
        }

        h3 {
            color: #1e40af;
            margin-top: 25px;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-container {
            max-width: 600px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }

        input[readonly] {
            background: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        button {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            background: #1d4ed8;
        }

        button:hover {
            background: #1e40af;
        }

        .submit-button {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
        }

        .close-button {
            background: #d97706;
        }

        .close-button:hover {
            background: #b45309;
        }

        .delete-button {
            background: #dc2626;
        }

        .delete-button:hover {
            background: #b91c1c;
        }

        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-top: 15px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th {
            background: #1e3a8a;
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            color: #475569;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .status-active {
            color: #15803d;
            font-weight: bold;
        }

        .status-closed {
            color: #dc2626;
            font-weight: bold;
        }

        .action-form {
            margin-bottom: 5px;
        }

        hr {
            margin: 30px 0;
            border: none;
            border-top: 1px solid #e2e8f0;
        }

        .pagination {
            margin-top: 20px;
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

            .main-content {
                padding: 25px 4%;
            }
        }

        @media (max-width: 600px) {
            .brand h2 {
                font-size: 16px;
            }

            .main-content {
                padding: 15px 3%;
            }

            .content {
                padding: 18px;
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
            <a href="{{ route('guru.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('guru.sessions') }}" class="active">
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

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        <div class="content">

            <h2>Sesi Absensi Guru</h2>

            @if(session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="message error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="message error">
                    {{ $errors->first() }}
                </div>
            @endif

            <h3>Buat Sesi Absensi</h3>

            <div class="form-container">
                <form method="POST" action="{{ route('guru.sessions.store') }}">
                    @csrf

                    <label>Nama Sesi</label>
                    <input
                        type="text"
                        name="session_name"
                        placeholder="Contoh: Absensi Pagi"
                        value="{{ old('session_name') }}"
                        required
                    >

                    <label>Target Absensi</label>
                    <select name="target_role" id="target_role" required>
                        <option value="siswa" {{ old('target_role', 'siswa') == 'siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>

                        <option value="guru" {{ old('target_role') == 'guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                    </select>

                    <div id="class_field">
                        <label>Pilih Kelas</label>
                        <select name="class_id" id="class_id">
                            <option value="">-- Pilih Kelas --</option>

                            @foreach($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <label>Lokasi Absensi</label>
                    <select name="location_id" required>
                        <option value="">-- Pilih Lokasi --</option>

                        @foreach($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->location_name }}
                            </option>
                        @endforeach
                    </select>

                    <label>Tanggal Absensi</label>
                    <input
                        type="date"
                        name="session_date"
                        value="{{ now()->toDateString() }}"
                        readonly
                        required
                    >

                    <label>Jam Mulai</label>
                    <input
                        type="time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                        required
                    >

                    <label>Jam Selesai</label>
                    <input
                        type="time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                        required
                    >

                    <button type="submit" class="submit-button">
                        Buat Sesi
                    </button>
                </form>
            </div>

            <hr>

            <h3>Daftar Sesi Absensi</h3>

            <div class="table-card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Sesi</th>
                                <th>Target</th>
                                <th>Kelas</th>
                                <th>Tanggal</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($sessions as $session)
                                <tr>
                                    <td>{{ $sessions->firstItem() + $loop->index }}</td>
                                    <td>{{ $session->session_name }}</td>
                                    <td>{{ ucfirst($session->target_role) }}</td>
                                    <td>{{ $session->class_name ?? '-' }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($session->start_time)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }}
                                    </td>

                                    <td>
                                        @if($session->is_active)
                                            <span class="status-active">Aktif</span>
                                        @else
                                            <span class="status-closed">Ditutup</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($session->is_active)
                                            <form method="POST"
                                                action="{{ route('guru.sessions.close', $session->id) }}"
                                                class="action-form"
                                                onsubmit="return confirm('Yakin ingin menutup sesi ini?')">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="close-button">
                                                    Tutup Sesi
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST"
                                            action="{{ route('guru.sessions.delete', $session->id) }}"
                                            class="action-form"
                                            onsubmit="return confirm('Yakin ingin menghapus sesi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-button">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" style="text-align:center; padding:25px;">
                                        Belum ada sesi absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination">
                {{ $sessions->links() }}
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <p>© {{ date('Y') }} Sistem Absensi Sekolah</p>
            <p>Panel Guru</p>
        </div>

    </main>

</div>

<script>
    const targetRole = document.getElementById('target_role');
    const classField = document.getElementById('class_field');
    const classSelect = document.getElementById('class_id');

    function toggleClass() {
        const isGuru = targetRole.value === 'guru';

        classField.style.display = isGuru ? 'none' : 'block';
        classSelect.required = !isGuru;

        if (isGuru) {
            classSelect.value = '';
        }
    }

    targetRole.addEventListener('change', toggleClass);
    toggleClass();
</script>

</body>
</html>
