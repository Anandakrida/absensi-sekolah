
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Absensi Pagi</title>

    <link rel="stylesheet" href="{{ asset('css/morning-attendance.css') }}">
</head>
<body>

    <div class="page-container">

        <!-- HEADER -->
        <div class="page-header">
            <h1>Pengaturan Absensi Pagi</h1>
            <p>Kelola jadwal dan lokasi absensi kedatangan siswa.</p>
        </div>

        <!-- KEMBALI -->
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            ← Kembali ke Dashboard
        </a>

        <!-- NOTIFIKASI -->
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

        <!-- STATUS ABSENSI -->
        <div class="status-card">

            <div class="status-information">
                <h3>Status Absensi Pagi</h3>

                <p>
                    Pantau apakah absensi pagi sedang dibuka atau ditutup.
                </p>

                @if($settings && $settings->is_open)
                    <span class="status-badge open">
                        ● ABSENSI SEDANG DIBUKA
                    </span>
                @else
                    <span class="status-badge closed">
                        ● ABSENSI DITUTUP
                    </span>
                @endif
            </div>

            <form action="{{ route('admin.morning-attendance.toggle') }}" method="POST">
                @csrf

                @if($settings && $settings->is_open)
                    <button type="submit" class="btn-close">
                        Tutup Absensi
                    </button>
                @else
                    <button type="submit" class="btn-open">
                        Buka Absensi
                    </button>
                @endif
            </form>

        </div>

        <!-- FORM PENGATURAN -->
        <div class="setting-section">

            <div class="section-header">
                <h2>Jadwal dan Lokasi Absensi</h2>
                <p>
                    Tentukan lokasi sekolah dan waktu operasional absensi pagi.
                </p>
            </div>

            <form action="{{ route('admin.morning-attendance.settings') }}" method="POST">
                @csrf

                <!-- LOKASI -->
                <div class="form-group">
                    <label for="location_id">Lokasi Absensi</label>

                    <select name="location_id" id="location_id" required>
                        <option value="">Pilih lokasi sekolah</option>

                        @foreach($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('location_id', $settings->location_id ?? '') == $location->id ? 'selected' : '' }}>

                                {{ $location->location_name }}
                                (Radius {{ $location->radius }} meter)

                            </option>
                        @endforeach
                    </select>

                    @if($locations->isEmpty())
                        <small class="warning">
                            Belum ada lokasi sekolah. Tambahkan lokasi terlebih dahulu.
                        </small>
                    @endif
                </div>

                <!-- JAM MULAI -->
                <div class="form-group">
                    <label for="open_time">Jam Mulai Absensi</label>

                    <input
                        type="time"
                        name="open_time"
                        id="open_time"
                        value="{{ old('open_time', isset($settings->open_time) ? substr($settings->open_time, 0, 5) : '06:00') }}"
                        required
                    >

                    <small>
                        Waktu mulai siswa diperbolehkan melakukan absensi.
                    </small>
                </div>

                <!-- BATAS TEPAT WAKTU -->
                <div class="form-group">
                    <label for="ontime_until">Batas Waktu Tepat Waktu</label>

                    <input
                        type="time"
                        name="ontime_until"
                        id="ontime_until"
                        value="{{ old('ontime_until', isset($settings->ontime_until) ? substr($settings->ontime_until, 0, 5) : '06:45') }}"
                        required
                    >

                    <small>
                        Siswa yang melakukan absensi setelah waktu ini akan dihitung terlambat.
                    </small>
                </div>

                <!-- JAM TUTUP -->
                <div class="form-group">
                    <label for="close_time">Jam Penutupan Absensi</label>

                    <input
                        type="time"
                        name="close_time"
                        id="close_time"
                        value="{{ old('close_time', isset($settings->close_time) ? substr($settings->close_time, 0, 5) : '07:10') }}"
                        required
                    >

                    <small>
                        Setelah waktu ini, absensi pagi tidak dapat dilakukan.
                    </small>
                </div>

                <!-- INFORMASI -->
                <div class="info-box">
                    <h4>Informasi Pengaturan</h4>

                    <p>
                        Absensi siswa menggunakan foto dan lokasi GPS.
                        Siswa hanya dapat melakukan absensi ketika admin
                        membuka absensi dan masih berada dalam jadwal
                        yang telah ditentukan.
                    </p>
                </div>

                <!-- TOMBOL SIMPAN -->
                <button type="submit" class="btn-save">
                    Simpan Pengaturan
                </button>

            </form>

        </div>

    </div>

</body>
</html>
