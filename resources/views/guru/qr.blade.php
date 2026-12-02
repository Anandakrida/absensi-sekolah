
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>QR Code Absensi Guru</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .content {
            max-width: 1000px;
            margin: 30px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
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

        .back-button {
            display: inline-block;
            text-decoration: none;
            color: #1e40af;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 500px;
        }

        label {
            font-weight: bold;
        }

        select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            border: none;
            background: #1d4ed8;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1e40af;
        }

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .qr-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .qr-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .qr-card h3 {
            margin-top: 0;
        }

        .qr-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
            padding: 15px;
            background: white;
            min-height: 220px;
        }

        .qr-image img {
            max-width: 100%;
        }

        .countdown {
            font-size: 28px;
            font-weight: bold;
            color: #1d4ed8;
            margin: 15px 0;
        }

        .expired-message {
            color: #dc2626;
            font-weight: bold;
            display: none;
        }

        .qr-token {
            font-size: 11px;
            color: #64748b;
            word-break: break-all;
        }

        .empty-message {
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            body {
                padding: 10px;
            }

            .content {
                padding: 20px;
                margin: 10px auto;
            }
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .content {
                box-shadow: none;
                margin: 0;
            }

            .qr-card {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<div class="content">

    <h2>QR Code Absensi</h2>

    <a href="{{ route('guru.dashboard') }}" class="back-button no-print">
        &larr; Kembali ke Dashboard Guru
    </a>

    @if(session('success'))
        <div class="message success no-print">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="message error no-print">
            {{ $errors->first() }}
        </div>
    @endif

    <h3>Generate QR Code</h3>

    @if($sessions->count() > 0)

        <form method="POST"
              action="{{ route('guru.qr.generate') }}"
              class="no-print">

            @csrf

            <label for="session_id">Pilih Sesi Absensi</label>

            <select name="session_id" id="session_id" required>
                <option value="">Pilih sesi aktif</option>

                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">
                        {{ $session->session_name }}
                        - {{ date('d-m-Y H:i', strtotime($session->start_time)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">
                Generate QR Code
            </button>

        </form>

    @else

        <p class="empty-message">
            Belum ada sesi absensi yang aktif dan sedang berlangsung.
            Buat atau aktifkan sesi absensi terlebih dahulu.
        </p>

    @endif

    <h3>QR Code Terbaru</h3>

    @if(session('qr_token'))

        <div class="qr-container">

            <div class="qr-card">

                <h3>QR Absensi Siswa</h3>

                <p>
                    QR ini hanya berlaku selama 2 menit.
                </p>

                <div class="qr-image" id="qr-current"></div>

                <div class="countdown" id="countdown">
                    02:00
                </div>

                <p id="qr-expired" class="expired-message">
                    QR sudah kedaluwarsa. Silakan buat QR baru.
                </p>

                <p class="qr-token">
                    Token QR hanya berlaku untuk sesi yang dipilih.
                </p>

                <button type="button"
                        class="no-print"
                        id="print-button"
                        onclick="printQR()">
                    Cetak QR
                </button>

            </div>

        </div>

    @else

        <p class="empty-message">
            Belum ada QR baru yang dibuat.
            Pilih sesi absensi untuk membuat QR.
        </p>

    @endif

</div>

@if(session('qr_token'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    const token = @json(session('qr_token'));

    // QR berisi token langsung agar cocok dengan sistem scan siswa.
    const qrContainer = document.getElementById('qr-current');

    if (typeof QRCode === 'undefined') {
        qrContainer.textContent = 'Gagal memuat QR Code. Periksa koneksi internet.';
        return;
    }

    new QRCode(qrContainer, {
        text: token,
        width: 200,
        height: 200,
        colorDark: '#172554',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    let remaining = 120;

    const countdown = document.getElementById('countdown');
    const expired = document.getElementById('qr-expired');
    const printButton = document.getElementById('print-button');

    const createdAt = Date.now();
    const expiresAt = createdAt + (120 * 1000);

    function updateCountdown() {

        remaining = Math.max(
            0,
            Math.ceil((expiresAt - Date.now()) / 1000)
        );

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        countdown.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (remaining <= 0) {

            clearInterval(timer);

            countdown.style.display = 'none';
            expired.style.display = 'block';
            printButton.disabled = true;

            qrContainer.style.opacity = '0.2';

            return;
        }
    }

    updateCountdown();

    const timer = setInterval(updateCountdown, 1000);
});

function printQR() {

    const qr = document.getElementById('qr-current');
    const image = qr.querySelector('img');
    const countdown = document.getElementById('countdown');

    if (!image) {
        alert('QR Code belum selesai dibuat.');
        return;
    }

    if (countdown.style.display === 'none') {
        alert('QR sudah kedaluwarsa.');
        return;
    }

    const win = window.open('', '_blank');

    if (!win) {
        alert('Izinkan pop-up untuk mencetak QR.');
        return;
    }

    win.document.write(`
        <html>
        <head>
            <title>QR Absensi Sekolah</title>
        </head>
        <body style="text-align:center;font-family:Arial;padding:30px">
            <h2>QR CODE ABSENSI SEKOLAH</h2>
            <img src="${image.src}" width="250">
            <p>QR berlaku selama 2 menit sejak dibuat.</p>
            <script>
                window.onload = function() {
                    window.print();
                };
            <\/script>
        </body>
        </html>
    `);

    win.document.close();
}
</script>
@endif

</body>
</html>
