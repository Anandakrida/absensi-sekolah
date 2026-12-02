
<!-- CARD SCAN QR -->
<div class="card scan-card">

    <h3>📷 Scan QR Absensi</h3>

    <p>
        Silakan scan QR Code yang ditampilkan oleh guru
        untuk melakukan absensi.
    </p>

    <div id="reader"></div>

    <button type="button" id="startScan" class="btn-primary">
        Mulai Scan QR
    </button>

    <button type="button" id="stopScan" class="logout"
        style="display:none;">
        Tutup Kamera
    </button>

    <p id="scanMessage"></p>

</div>

<!-- RIWAYAT ABSENSI -->
<div class="card">

    <h3>📋 Riwayat Absensi</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sesi Absensi</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->session_name ?? '-' }}</td>
                        <td>{{ $item->attendance_status }}</td>
                        <td>{{ $item->check_in_time }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            Belum ada riwayat absensi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
