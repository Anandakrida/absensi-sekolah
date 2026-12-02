<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data Absensi</title>

<link rel="stylesheet" href="{{ asset('css/index.css') }}?v=2">

<style>
    .foto-absensi {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .foto-kosong {
        color: #888;
        font-size: 12px;
    }

    .absensi-tabs {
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

    .absensi-section {
        display: none;
        margin-top: 20px;
    }

    .absensi-section.active {
        display: block;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        margin-top: 15px;
    }

    .table-wrapper table {
        min-width: 750px;
        width: 100%;
        border-collapse: collapse;
    }

    .table-wrapper th,
    .table-wrapper td {
        padding: 10px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .table-wrapper th {
        background: #f1f5f9;
    }

    .jenis-absensi {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        background: #dbeafe;
        color: #1d4ed8;
    }

    .empty {
        text-align: center !important;
        color: #777;
        padding: 20px !important;
    }

    .pagination-wrapper {
        margin-top: 15px;
    }
</style>
</head>

<body>

<div class="content">

    <h2>Data Absensi</h2>

    <a href="{{ route('admin.dashboard') }}">Kembali</a>

    {{-- FILTER --}}
    <form method="GET" style="margin-top:20px;">
        <input
            type="date"
            name="date"
            value="{{ request('date') }}"
        >

        <select name="status">
            <option value="">Semua Status</option>

            @foreach(['Hadir','Terlambat','Izin','Sakit','Alfa'] as $status)
                <option value="{{ $status }}"
                    {{ request('status') == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filter</button>
    </form>

    {{-- TOMBOL PEMBAGIAN ABSENSI --}}
    <div class="absensi-tabs">
        <button
            type="button"
            class="tab-button active"
            onclick="tampilkanAbsensi('pagi', this)">
            Absensi Pagi
        </button>

        <button
            type="button"
            class="tab-button"
            onclick="tampilkanAbsensi('mapel', this)">
            Absensi Per Mapel
        </button>
    </div>

    {{-- ======================================
         ABSENSI PAGI
    ======================================= --}}
    <div id="absensi-pagi" class="absensi-section active">

        <h3>Data Absensi Pagi</h3>
        <p>Data kehadiran siswa menggunakan foto.</p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>NIS</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $dataPagi = $attendances->getCollection()
                            ->filter(function ($attendance) {
                                return $attendance->attendance_method === 'photo';
                            });
                    @endphp

                    @forelse($dataPagi as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if(!empty($attendance->photo_path))
                                    <a
                                        href="{{ asset('storage/' . $attendance->photo_path) }}"
                                        target="_blank">

                                        <img
                                            src="{{ asset('storage/' . $attendance->photo_path) }}"
                                            alt="Foto Absensi"
                                            class="foto-absensi">
                                    </a>
                                @else
                                    <span class="foto-kosong">
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>

                            <td>{{ $attendance->name }}</td>
                            <td>{{ $attendance->class_name ?? '-' }}</td>
                            <td>{{ $attendance->nis }}</td>
                            <td>{{ $attendance->date }}</td>
                            <td>{{ $attendance->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada data absensi pagi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ======================================
         ABSENSI PER MAPEL
    ======================================= --}}
    <div id="absensi-mapel" class="absensi-section">

        <h3>Data Absensi Per Mapel</h3>
        <p>Data kehadiran siswa menggunakan scan QR Code.</p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>NIS</th>
                        <th>Mata Pelajaran / Sesi</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $dataMapel = $attendances->getCollection()
                            ->filter(function ($attendance) {
                                return $attendance->attendance_method === 'qr_code';
                            });
                    @endphp

                    @forelse($dataMapel as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $attendance->name }}</td>
                            <td>{{ $attendance->class_name ?? '-' }}</td>
                            <td>{{ $attendance->nis }}</td>

                            <td>
                                {{ $attendance->session_name
                                    ?? $attendance->subject_name
                                    ?? '-' }}
                            </td>

                            <td>{{ $attendance->date }}</td>

                            <td>
                                {{ $attendance->check_in_time
                                    ? \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i:s')
                                    : '-' }}
                            </td>

                            <td>{{ $attendance->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Tidak ada data absensi per mapel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="pagination-wrapper">
        {{ $attendances->links() }}
    </div>

</div>

<script>
    function tampilkanAbsensi(jenis, tombol) {
        document.querySelectorAll('.absensi-section')
            .forEach(function(section) {
                section.classList.remove('active');
            });

        document.querySelectorAll('.tab-button')
            .forEach(function(button) {
                button.classList.remove('active');
            });

        document.getElementById('absensi-' + jenis)
            .classList.add('active');

        tombol.classList.add('active');
    }
</script>

</body>
</html>
