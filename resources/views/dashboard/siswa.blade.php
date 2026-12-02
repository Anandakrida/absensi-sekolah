
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Siswa</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}?v=12345">
</head>

<body>

    <div class="navbar">
        <h2>Absensi Sekolah</h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p>Selamat datang di dashboard siswa.</p>
        </div>

        <div class="card">
            <h3>Informasi Siswa</h3>

            <div class="student-info">
                <div class="student-info-item">
                    <small>Nama Siswa</small>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>

                <div class="student-info-item">
                    <small>NIS</small>
                    <strong>{{ $siswa->nis ?? '-' }}</strong>
                </div>

                <div class="student-info-item">
                    <small>Kelas</small>
                    <strong>{{ $siswa->class_name ?? '-' }}</strong>
                </div>

                <div class="student-info-item">
                    <small>Jurusan</small>
                    <strong>{{ $siswa->major ?? '-' }}</strong>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Riwayat Kehadiran</h3>
            <p>
                Total kehadiran tercatat:
                <strong>{{ $totalKehadiran }}</strong>
            </p>
        </div>

        <!-- ABSENSI FOTO PAGI -->
        <div class="card">

            <h3>📸 Absensi Pagi - Foto dan GPS</h3>

            @if($morningAttendanceToday)

                <p class="attendance-status">
                    Kamu sudah melakukan absensi pagi hari ini.
                </p>

                <p style="margin-top: 12px;">
                    Status:
                    <strong>{{ ucfirst($morningAttendanceToday->attendance_status) }}</strong>
                </p>

                <p>
                    Waktu:
                    {{ $morningAttendanceToday->check_in_time }}
                </p>

                @if($morningAttendanceToday->photo_path)
                    <img
                        src="{{ asset('storage/' . $morningAttendanceToday->photo_path) }}"
                        alt="Foto absensi"
                        style="width:180px; max-width:100%; margin-top:12px; border-radius:10px;"
                    >
                @endif

            @else

                @if($morningSettings && $morningSettings->is_open)
                    <p class="attendance-status">
                        Absensi pagi sedang dibuka
                    </p>
                @else
                    <p class="attendance-closed">
                        Absensi pagi sedang ditutup
                    </p>
                @endif

                <p style="margin-top:12px;">
                    Ambil foto melalui kamera dan izinkan akses lokasi
                    untuk melakukan absensi pagi.
                </p>

                <div class="photo-info">
                    <strong>Jadwal absensi:</strong><br>

                    @if($morningSettings)
                        Mulai:
                        {{ substr($morningSettings->open_time, 0, 5) }}<br>

                        Batas tepat waktu:
                        {{ substr($morningSettings->ontime_until, 0, 5) }}<br>

                        Ditutup:
                        {{ substr($morningSettings->close_time, 0, 5) }}
                    @else
                        Pengaturan absensi belum tersedia.
                    @endif
                </div>

                <video
                    id="photoCamera"
                    class="photo-video"
                    autoplay
                    playsinline
                    muted
                    style="display:none;"
                ></video>

                <canvas id="photoCanvas" style="display:none;"></canvas>

                <img
                    id="photoPreview"
                    class="photo-preview"
                    alt="Preview foto absensi"
                >

                <div class="photo-buttons">

                    <button
                        type="button"
                        id="startPhotoCamera"
                        class="btn-camera"
                        {{ !$morningSettings || !$morningSettings->is_open ? 'disabled' : '' }}
                    >
                        Buka Kamera
                    </button>

                    <button
                        type="button"
                        id="capturePhoto"
                        class="btn-capture"
                        style="display:none;"
                    >
                        Ambil Foto
                    </button>

                    <button
                        type="button"
                        id="retakePhoto"
                        class="btn-retake"
                        style="display:none;"
                    >
                        Ulangi Foto
                    </button>

                    <button
                        type="button"
                        id="sendPhoto"
                        class="btn-send"
                        style="display:none;"
                    >
                        Kirim Absensi
                    </button>

                </div>

                <p id="photoMessage" class="photo-message"></p>

            @endif

        </div>

        <!-- SCAN QR -->
        <div class="card scan-card">

            <h3>📷 Scan QR Absensi</h3>

            <p>
                Scan QR Code yang ditampilkan oleh guru
                untuk melakukan absensi.
            </p>

            <div id="reader" style="width:100%; max-width:400px; margin:20px auto;"></div>

            <div class="scan-buttons">
                <button type="button" id="startScan">
                    Mulai Scan QR
                </button>

                <button
                    type="button"
                    id="stopScan"
                    class="logout"
                    style="display:none;"
                >
                    Tutup Kamera
                </button>
            </div>

            <p id="scanMessage"></p>

        </div>

        <!-- RIWAYAT ABSENSI -->
        <div class="card history-card">

            <h3>📋 Riwayat Absensi</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Sesi Absensi</th>
                            <th>Status</th>
                            <th>Metode</th>
                            <th>Waktu Kehadiran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->session_name ?? '-' }}</td>
                                <td>{{ ucfirst($item->attendance_status) }}</td>
                                <td>
                                    {{ $item->attendance_method === 'photo' ? 'Foto' : 'QR Code' }}
                                </td>
                                <td>{{ $item->check_in_time }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    Belum ada riwayat absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <!-- ======================================
         LIBRARY QR SCANNER
    ======================================= -->

    <script
        src="{{ asset('js/html5-qrcode.min.js') }}"
        onerror="loadQRBackup()">
    </script>

    <script>
        // ======================================
        // LOAD LIBRARY CADANGAN
        // ======================================

        function loadQRBackup() {
            if (typeof Html5Qrcode !== 'undefined') return;

            const script = document.createElement('script');

            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js';

            script.onload = function () {
                console.log('Library QR berhasil dimuat dari CDN.');
                checkQRLibrary();
            };

            script.onerror = function () {
                showScanMessage(
                    'Library QR gagal dimuat dari lokal maupun CDN. Periksa koneksi internet.',
                    'red'
                );
            };

            document.head.appendChild(script);
        }

        function checkQRLibrary() {
            if (typeof Html5Qrcode !== 'undefined') {
                console.log('Library QR siap digunakan.');
                showScanMessage('Library QR berhasil dimuat. Siap melakukan scan.', 'green');
            } else {
                loadQRBackup();
            }
        }

        // ======================================
        // KONFIGURASI REQUEST
        // ======================================

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        const photoUrl = "{{ route('siswa.attendance.photo', [], false) }}";
        const qrUrl = "{{ route('siswa.scan', [], false) }}";

        async function readServerResponse(response) {
            const responseText = await response.text();

            let result;

            try {
                result = JSON.parse(responseText);
            } catch (error) {
                if (response.status === 419) {
                    throw new Error('Sesi atau CSRF token kedaluwarsa. Silakan login ulang.');
                }

                if (response.status === 401) {
                    throw new Error('Sesi login berakhir. Silakan login ulang.');
                }

                if (response.status === 404) {
                    throw new Error('Alamat absensi tidak ditemukan (404).');
                }

                if (response.status >= 500) {
                    throw new Error('Terjadi kesalahan pada server Laravel (' + response.status + ').');
                }

                throw new Error('Respons server tidak dikenali (' + response.status + ').');
            }

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Permintaan gagal (' + response.status + ').');
            }

            return result;
        }

        // ======================================
        // ABSENSI FOTO
        // ======================================

        let photoStream = null;
        let capturedPhoto = null;

        const photoCamera = document.getElementById('photoCamera');
        const photoCanvas = document.getElementById('photoCanvas');
        const photoPreview = document.getElementById('photoPreview');

        const startPhotoCamera = document.getElementById('startPhotoCamera');
        const capturePhoto = document.getElementById('capturePhoto');
        const retakePhoto = document.getElementById('retakePhoto');
        const sendPhoto = document.getElementById('sendPhoto');
        const photoMessage = document.getElementById('photoMessage');

        function showPhotoMessage(text, success = false) {
            if (!photoMessage) return;

            photoMessage.textContent = text;
            photoMessage.style.color = success ? 'green' : 'red';
        }

        async function stopPhotoCamera() {
            if (photoStream) {
                photoStream.getTracks().forEach(track => track.stop());
                photoStream = null;
            }

            if (photoCamera) {
                photoCamera.srcObject = null;
            }
        }

        if (startPhotoCamera) {
            startPhotoCamera.addEventListener('click', async function () {

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    showPhotoMessage('Browser tidak mendukung kamera. Gunakan HTTPS.');
                    return;
                }

                try {
                    await stopPhotoCamera();

                    photoStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'user' },
                        audio: false
                    });

                    photoCamera.srcObject = photoStream;
                    photoCamera.style.display = 'block';
                    photoPreview.style.display = 'none';

                    await photoCamera.play();

                    startPhotoCamera.style.display = 'none';
                    capturePhoto.style.display = 'inline-block';

                    showPhotoMessage('Kamera berhasil dibuka. Silakan ambil foto.', true);

                } catch (error) {
                    console.error('Error kamera:', error);
                    showPhotoMessage('Gagal membuka kamera: ' + error.message);
                }
            });
        }

        if (capturePhoto) {
            capturePhoto.addEventListener('click', function () {

                if (!photoCamera.videoWidth) {
                    showPhotoMessage('Kamera belum siap. Coba beberapa saat lagi.');
                    return;
                }

                photoCanvas.width = photoCamera.videoWidth;
                photoCanvas.height = photoCamera.videoHeight;

                const context = photoCanvas.getContext('2d');

                context.drawImage(
                    photoCamera,
                    0,
                    0,
                    photoCanvas.width,
                    photoCanvas.height
                );

                photoCanvas.toBlob(async function (blob) {

                    if (!blob) {
                        showPhotoMessage('Gagal mengambil foto.');
                        return;
                    }

                    capturedPhoto = new File(
                        [blob],
                        'absensi-' + Date.now() + '.jpg',
                        { type: 'image/jpeg' }
                    );

                    photoPreview.src = URL.createObjectURL(blob);
                    photoPreview.style.display = 'block';
                    photoCamera.style.display = 'none';

                    await stopPhotoCamera();

                    capturePhoto.style.display = 'none';
                    retakePhoto.style.display = 'inline-block';
                    sendPhoto.style.display = 'inline-block';

                    showPhotoMessage('Foto berhasil diambil. Periksa foto sebelum mengirim.', true);

                }, 'image/jpeg', 0.85);
            });
        }

        if (retakePhoto) {
            retakePhoto.addEventListener('click', function () {

                capturedPhoto = null;

                photoPreview.style.display = 'none';
                retakePhoto.style.display = 'none';
                sendPhoto.style.display = 'none';

                startPhotoCamera.click();
            });
        }

        if (sendPhoto) {
            sendPhoto.addEventListener('click', function () {

                if (!capturedPhoto) {
                    showPhotoMessage('Ambil foto terlebih dahulu.');
                    return;
                }

                if (!navigator.geolocation) {
                    showPhotoMessage('Browser tidak mendukung GPS.');
                    return;
                }

                sendPhoto.disabled = true;
                showPhotoMessage('Mengambil lokasi GPS...');

                navigator.geolocation.getCurrentPosition(

                    async function (position) {

                        try {
                            const formData = new FormData();

                            formData.append('photo', capturedPhoto);
                            formData.append('latitude', position.coords.latitude);
                            formData.append('longitude', position.coords.longitude);
                            formData.append('location_accuracy', position.coords.accuracy);

                            showPhotoMessage('Mengirim foto dan data lokasi...');

                            const response = await fetch(photoUrl, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: formData
                            });

                            const result = await readServerResponse(response);

                            showPhotoMessage(result.message || 'Absensi berhasil!', true);

                            await stopPhotoCamera();

                            setTimeout(function () {
                                window.location.reload();
                            }, 1500);

                        } catch (error) {
                            console.error('Error absensi foto:', error);
                            showPhotoMessage(error.message || 'Gagal mengirim absensi.');
                            sendPhoto.disabled = false;
                        }
                    },

                    function (error) {

                        console.error('Error GPS:', error);

                        let errorMessage = 'Gagal mengambil lokasi GPS.';

                        if (error.code === 1) {
                            errorMessage = 'Izin lokasi ditolak. Izinkan akses lokasi di browser.';
                        } else if (error.code === 2) {
                            errorMessage = 'Lokasi tidak dapat ditemukan. Coba aktifkan GPS.';
                        } else if (error.code === 3) {
                            errorMessage = 'Pengambilan lokasi terlalu lama. Coba lagi.';
                        }

                        showPhotoMessage(errorMessage);
                        sendPhoto.disabled = false;
                    },

                    {
                        enableHighAccuracy: true,
                        timeout: 20000,
                        maximumAge: 0
                    }
                );
            });
        }

        // ======================================
        // SCAN QR
        // ======================================

        let scanner = null;
        let sedangMemproses = false;

        const startButton = document.getElementById('startScan');
        const stopButton = document.getElementById('stopScan');
        const message = document.getElementById('scanMessage');

        function showScanMessage(text, color = 'black') {
            if (!message) return;

            message.textContent = text;
            message.style.color = color;
        }

        async function stopQRScanner() {
            if (scanner) {
                try {
                    if (scanner.isScanning) {
                        await scanner.stop();
                    }

                    await scanner.clear();
                } catch (error) {
                    console.warn('Gagal menghentikan scanner:', error);
                }

                scanner = null;
            }
        }

        // PROSES HASIL QR
        async function processQRCode(decodedText) {

            if (sedangMemproses) return;

            sedangMemproses = true;

            showScanMessage('QR berhasil dibaca. Memeriksa lokasi GPS...', 'blue');

            try {
                if (scanner && scanner.isScanning) {
                    await scanner.stop();
                }

                navigator.geolocation.getCurrentPosition(

                    async function (position) {

                        try {
                            const response = await fetch(qrUrl, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({
                                    token: decodedText,
                                    latitude: position.coords.latitude,
                                    longitude: position.coords.longitude
                                })
                            });

                            const result = await readServerResponse(response);

                            showScanMessage(result.message || 'Absensi berhasil!', 'green');

                            startButton.style.display = 'none';
                            stopButton.style.display = 'none';

                            setTimeout(function () {
                                window.location.reload();
                            }, 1500);

                        } catch (error) {

                            console.error('Error scan QR:', error);

                            showScanMessage(error.message, 'red');

                            sedangMemproses = false;
                            startButton.disabled = false;
                            startButton.style.display = 'inline-block';
                            stopButton.style.display = 'none';
                        }
                    },

                    function (error) {

                        console.error('Error GPS:', error);

                        let errorMessage = 'Gagal mendapatkan lokasi GPS.';

                        if (error.code === 1) {
                            errorMessage = 'Izin lokasi ditolak. Aktifkan izin lokasi browser.';
                        } else if (error.code === 2) {
                            errorMessage = 'Lokasi tidak ditemukan. Periksa GPS HP.';
                        } else if (error.code === 3) {
                            errorMessage = 'Waktu mendapatkan lokasi habis. Coba lagi.';
                        }

                        showScanMessage(errorMessage, 'red');

                        sedangMemproses = false;
                        startButton.disabled = false;
                        startButton.style.display = 'inline-block';
                        stopButton.style.display = 'none';
                    },

                    {
                        enableHighAccuracy: true,
                        timeout: 20000,
                        maximumAge: 0
                    }
                );

            } catch (error) {

                console.error('Error memproses QR:', error);

                showScanMessage(error.message, 'red');

                sedangMemproses = false;
                startButton.disabled = false;
                startButton.style.display = 'inline-block';
                stopButton.style.display = 'none';
            }
        }

        // MULAI SCAN QR
        startButton.addEventListener('click', async function () {

            if (typeof Html5Qrcode === 'undefined') {
                showScanMessage(
                    'Library QR belum siap. Muat ulang halaman dan periksa koneksi internet.',
                    'red'
                );
                return;
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showScanMessage(
                    'Browser tidak mendukung kamera. Pastikan menggunakan HTTPS Ngrok.',
                    'red'
                );
                return;
            }

            if (!navigator.geolocation) {
                showScanMessage('Browser tidak mendukung GPS.', 'red');
                return;
            }

            startButton.disabled = true;
            showScanMessage('Meminta akses kamera HP...', 'blue');

            try {

                // Meminta akses kamera HP
                const permissionStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' }
                    },
                    audio: false
                });

                permissionStream.getTracks().forEach(track => track.stop());

                showScanMessage('Mendeteksi kamera HP...', 'blue');

                let cameras = [];

                try {
                    cameras = await Html5Qrcode.getCameras();
                } catch (error) {
                    console.warn('Deteksi kamera gagal:', error);
                }

                console.log('Kamera tersedia:', cameras);

                let selectedCamera = cameras.find(camera =>
                    /back|rear|environment|belakang/i.test(camera.label)
                );

                if (!selectedCamera && cameras.length > 0) {
                    selectedCamera = cameras[cameras.length - 1];
                }

                scanner = new Html5Qrcode('reader');

                const scanConfig = {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    },
                    aspectRatio: 1.0
                };

                const successCallback = async function (decodedText) {
                    await processQRCode(decodedText);
                };

                if (selectedCamera) {

                    try {
                        await scanner.start(
                            selectedCamera.id,
                            scanConfig,
                            successCallback
                        );
                    } catch (error) {
                        console.warn('Mencoba mode kamera belakang:', error);

                        await scanner.clear();
                        scanner = new Html5Qrcode('reader');

                        await scanner.start(
                            { facingMode: 'environment' },
                            scanConfig,
                            successCallback
                        );
                    }

                } else {

                    await scanner.start(
                        { facingMode: 'environment' },
                        scanConfig,
                        successCallback
                    );
                }

                startButton.style.display = 'none';
                stopButton.style.display = 'inline-block';

                showScanMessage(
                    'Kamera berhasil dibuka. Arahkan kamera ke QR Code guru.',
                    'green'
                );

            } catch (error) {

                console.error('Error kamera QR:', error);

                await stopQRScanner();

                let errorMessage = error.message;

                if (error.name === 'NotAllowedError') {
                    errorMessage = 'Izin kamera ditolak. Izinkan kamera melalui pengaturan Chrome.';
                } else if (error.name === 'NotFoundError') {
                    errorMessage = 'Kamera tidak ditemukan. Pastikan kamera HP tersedia.';
                } else if (error.name === 'NotReadableError') {
                    errorMessage = 'Kamera sedang digunakan aplikasi lain.';
                }

                showScanMessage('Gagal membuka kamera: ' + errorMessage, 'red');

                sedangMemproses = false;
                startButton.disabled = false;
                startButton.style.display = 'inline-block';
                stopButton.style.display = 'none';
            }
        });

        // TUTUP KAMERA QR
        stopButton.addEventListener('click', async function () {

            await stopQRScanner();

            sedangMemproses = false;

            startButton.disabled = false;
            startButton.style.display = 'inline-block';
            stopButton.style.display = 'none';

            showScanMessage('Kamera berhasil ditutup.', 'black');
        });

        // CEK LIBRARY SETELAH HALAMAN DIMUAT
        window.addEventListener('load', function () {
            checkQRLibrary();
        });

    </script>

</body>
</html>
