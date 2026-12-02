
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sesi Absensi</title>
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<div class="content">

<h2>Sesi Absensi</h2>
<a href="{{ route('admin.dashboard') }}">Kembali</a>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

@if($errors->any())
<p style="color:red">{{ $errors->first() }}</p>
@endif

<h3>Buat Sesi</h3>

<form method="POST" action="{{ route('admin.sessions.store') }}">
@csrf

<label>Nama Sesi</label>
<input type="text" name="session_name"
placeholder="Contoh: Absensi Pagi"
value="{{ old('session_name') }}" required>

<label>Target Absensi</label>
<select name="target_role" id="target_role" required>
    <option value="siswa">Siswa</option>
    <option value="guru">Guru</option>
</select>

<div id="class_field">
    <label>Pilih Kelas</label>
    <select name="class_id">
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

<label>Waktu Mulai</label>
<input type="datetime-local" name="start_time"
value="{{ old('start_time') }}" required>

<label>Waktu Selesai</label>
<input type="datetime-local" name="end_time"
value="{{ old('end_time') }}" required>

<button type="submit">Buat Sesi</button>
</form>

<hr>

<h3>Daftar Sesi</h3>

<table border="1" cellpadding="10" width="100%">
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

@forelse($sessions as $session)
<tr>
    <td>{{ $sessions->firstItem() + $loop->index }}</td>
    <td>{{ $session->session_name }}</td>
    <td>{{ $session->target_role }}</td>
    <td>{{ $session->class_name ?? '-' }}</td>
    <td>{{ $session->date }}</td>
    <td>{{ $session->start_time }}</td>
    <td>{{ $session->end_time }}</td>
    <td>
        {{ $session->status }}
    </td>
    <td>

        @if($session->is_active)
        <form method="POST"
        action="{{ route('admin.sessions.close', $session->id) }}">
            @csrf
            @method('PUT')
            <button type="submit">Tutup Sesi</button>
        </form>
        @endif

        <form method="POST"
        action="{{ route('admin.sessions.delete', $session->id) }}"
        onsubmit="return confirm('Hapus sesi?')">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>

    </td>
</tr>

@empty
<tr>
    <td colspan="9">Belum ada sesi absensi.</td>
</tr>
@endforelse

</table>

{{ $sessions->links() }}

</div>

<script>
const targetRole = document.getElementById('target_role');
const classField = document.getElementById('class_field');

function toggleClass() {
    if (targetRole.value === 'guru') {
        classField.style.display = 'none';
    } else {
        classField.style.display = 'block';
    }
}

targetRole.addEventListener('change', toggleClass);
toggleClass();
</script>

</body>
</html>
