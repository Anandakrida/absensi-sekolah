<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Absensi</title>

<link rel="stylesheet" href="{{ asset('css/index.css') }}?v=3">

<style>
    .report-tabs {
        display: flex;
        gap: 10px;
        margin: 20px 0;
        flex-wrap: wrap;
    }

    .tab-button {
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        background: #e2e8f0;
        color: #334155;
        font-weight: bold;
    }

    .tab-button.active {
        background: #2563eb;
        color: white;
    }

    .report-section {
        display: none;
        margin-top: 20px;
    }

    .report-section.active {
        display: block;
    }

    .filter-box {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
        margin: 20px 0;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-group label {
        font-weight: bold;
        font-size: 13px;
    }

    .filter-group input,
    .filter-group select {
        padding: 9px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .filter-box button,
    .print-button {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        background: #2563eb;
        color: white;
        cursor: pointer;
    }

    .print-button {
        background: #16a34a;
        margin: 10px 0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        margin-top: 15px;
    }

    table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
        font-size: 13px;
    }

    th {
        background: #f1f5f9;
    }

    .foto-absensi {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 7px;
    }

    .foto-kosong {
        color: #888;
        font-size: 12px;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #777;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .hadir {
        background: #dcfce7;
        color: #166534;
    }

    .terlambat {
        background: #fef3c7;
        color: #92400e;
    }

    .izin, .sakit {
        background: #dbeafe;
        color: #1e40af;
    }

    .alpha {
        background: #fee2e2;
        color: #991b1b;
    }

    .pagination-wrapper {
        margin-top: 15px;
    }

    @media print {
        body {
            background: white;
        }

        .no-print,
        .report-tabs,
        .pagination-wrapper {
            display: none !important;
        }

        .report-section {
            display: block !important;
            page-break-after: always;
        }

        .table-wrapper {
            overflow: visible;
        }

        table {
            min-width: 100%;
            font-size: 10px;
        }

        th, td {
            padding: 6px;
        }
    }
</style>
</head>

<body>

<div class="content">

    <h2>Laporan Absensi</h2>

    <div class="no-print">
        <a href="{{ route('admin.dashboard') }}">← Kembali</a>

        {{-- FILTER TANGGAL --}}
        <form method="GET" action="{{ route('admin.reports') }}"
              class="filter-box">

            <div class="filter-group">
                <label>Dari tanggal</label>
                <input type="date" name="from"
                       value="{{ request('from') }}">
            </div>

            <div class="filter-group">
                <label>Sampai tanggal</label>
                <input type="date" name="to"
                       value="{{ request('to') }}">
            </div>

            <div class="filter-group">
                <label>Kelas</label>
                <select name="kelas">
                    <option value="">Semua Kelas</option>

                    @foreach($classes as $kelas)
                        <option value="{{ $kelas->id }}"
                            {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>

            <button type="submit">Filter Laporan</button>
        </form>

        {{-- PILIH JENIS LAPORAN --}}
        <div class="report-tabs">

            <button type="button"
                class="tab-button active"
                onclick="tampilkanLaporan('pagi', this)">
                Laporan Absensi Pagi
            </button>

            <button type="button"
                class="tab-button"
                onclick="tampilkanLaporan('mapel', this)">
                Laporan Absensi Per Mapel
            </button>

        </div>

        <button type="button" class="print-button"
                onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    {{-- =====================================
         LAPORAN ABSENSI PAGI
    ====================================== --}}
    <div id="laporan-pagi" class="report-section active">

        <h3>Laporan Absensi Pagi</h3>
        <p>Data kehadiran siswa menggunakan foto.</p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($morningReports as $report)
                        <tr>
                            <td>
                                {{ $morningReports->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($report->photo_path)
                                    <a href="{{ asset('storage/' . $report->photo_path) }}"
                                       target="_blank">
                                        <img
                                            src="{{ asset('storage/' . $report->photo_path) }}"
                                            class="foto-absensi"
                                            alt="Foto Absensi">
                                    </a>
                                @else
                                    <span class="foto-kosong">
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>

                            <td>{{ $report->name }}</td>
                            <td>{{ $report->nis }}</td>
                            <td>{{ $report->class_name ?? '-' }}</td>
                            <td>{{ $report->date }}</td>

                            <td>
                                <span class="status {{ $report->status }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada laporan absensi pagi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper no-print">
            {{ $morningReports->appends(request()->query())->links() }}
        </div>

    </div>

    {{-- =====================================
         LAPORAN ABSENSI PER MAPEL
    ====================================== --}}
    <div id="laporan-mapel" class="report-section">

        <h3>Laporan Absensi Per Mapel</h3>
        <p>Data kehadiran siswa menggunakan QR Code.</p>

        {{-- FILTER SESI / MAPEL --}}
        <form method="GET" action="{{ route('admin.reports') }}"
              class="filter-box no-print">

            <input type="hidden" name="from"
                   value="{{ request('from') }}">

            <input type="hidden" name="to"
                   value="{{ request('to') }}">

            <input type="hidden" name="kelas"
                   value="{{ request('kelas') }}">

            <input type="hidden" name="status"
                   value="{{ request('status') }}">

            <div class="filter-group">
                <label>Pilih Mata Pelajaran / Sesi</label>

                <select name="session_id" required>
                    <option value="">Pilih sesi absensi</option>

                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}"
                            {{ request('session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->session_name }}
                            - {{ $session->class_name ?? 'Tanpa Kelas' }}
                            ({{ \Carbon\Carbon::parse($session->start_time)->format('d-m-Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Tampilkan Laporan</button>
        </form>

        @if($selectedSession)
            <p>
                <strong>Sesi:</strong>
                {{ $selectedSession->session_name }}
            </p>

            <p>
                <strong>Kelas:</strong>
                {{ $selectedSession->class_name ?? '-' }}
            </p>

            <p>
                <strong>Tanggal:</strong>
                {{ \Carbon\Carbon::parse($selectedSession->start_time)->format('d-m-Y') }}
            </p>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran / Sesi</th>
                        <th>Tanggal</th>
                        <th>Waktu Absen</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mapelReports as $report)
                        <tr>
                            <td>
                                {{ $mapelReports->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $report->name }}</td>
                            <td>{{ $report->nis }}</td>
                            <td>{{ $report->class_name ?? '-' }}</td>

                            <td>
                                {{ $selectedSession->session_name ?? '-' }}
                            </td>

                            <td>{{ $report->date }}</td>

                            <td>
                                {{ $report->check_in_time
                                    ? \Carbon\Carbon::parse($report->check_in_time)->format('H:i:s')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status {{ $report->status }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                @if($selectedSession)
                                    Tidak ada siswa pada sesi ini.
                                @else
                                    Pilih sesi absensi terlebih dahulu untuk melihat laporan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper no-print">
            {{ $mapelReports->appends(request()->query())->links() }}
        </div>

    </div>

</div>

<script>
    function tampilkanLaporan(jenis, tombol) {
        document.querySelectorAll('.report-section')
            .forEach(function(section) {
                section.classList.remove('active');
            });

        document.querySelectorAll('.tab-button')
            .forEach(function(button) {
                button.classList.remove('active');
            });

        document.getElementById('laporan-' + jenis)
            .classList.add('active');

        tombol.classList.add('active');
    }

    // Pertahankan tab laporan per mapel setelah filter sesi.
    const params = new URLSearchParams(window.location.search);

    if (params.has('session_id')) {
        const tombolMapel = document.querySelectorAll('.tab-button')[1];

        if (tombolMapel) {
            tampilkanLaporan('mapel', tombolMapel);
        }
    }
</script>

</body>
</html>
