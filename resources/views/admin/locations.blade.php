
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Lokasi Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
<div class="content">
    <h2>Lokasi Sekolah</h2>
    <a href="{{ route('admin.dashboard') }}">Kembali</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <h3>Tambah Lokasi</h3>
    <form method="POST" action="{{ route('admin.locations.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama lokasi" value="{{ old('name') }}" required>
        <input type="number" step="any" name="latitude" placeholder="Latitude" value="{{ old('latitude') }}" required>
        <input type="number" step="any" name="longitude" placeholder="Longitude" value="{{ old('longitude') }}" required>
        <input type="number" name="radius" placeholder="Radius dalam meter" value="{{ old('radius') }}" min="1" required>
        <button type="submit">Simpan Lokasi</button>
    </form>

    <h3>Daftar Lokasi</h3>
    @foreach($locations as $location)
        <div style="background:white;padding:20px;margin:15px 0;border-radius:10px">
            <form method="POST" action="{{ route('admin.locations.update', $location->id) }}">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $location->name }}" required>
                <input type="number" step="any" name="latitude" value="{{ $location->latitude }}" required>
                <input type="number" step="any" name="longitude" value="{{ $location->longitude }}" required>
                <input type="number" name="radius" value="{{ $location->radius }}" min="1" required>
                <button type="submit">Simpan Perubahan</button>
            </form>

            <form method="POST" action="{{ route('admin.locations.delete', $location->id) }}" onsubmit="return confirm('Hapus lokasi?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </div>
    @endforeach
</div>
</body>
</html>
