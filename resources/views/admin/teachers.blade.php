
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<div class="content" style="margin-left:0">

    <h2>Data Guru</h2>

    <a href="{{ route('admin.dashboard') }}">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <!-- TAMBAH GURU -->
    <h3>Tambah Guru</h3>

    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf

        <input type="text" name="name"
            placeholder="Nama guru"
            value="{{ old('name') }}" required>

        <input type="email" name="email"
            placeholder="Email"
            value="{{ old('email') }}" required>

        <input type="password" name="password"
            placeholder="Password" required>

        <input type="text" name="nip"
            placeholder="NIP"
            value="{{ old('nip') }}" required>

        <!-- PILIH GENDER -->
        <select name="gender" required>
            <option value="">Pilih Gender</option>
            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                Laki-laki
            </option>
            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>

        <button type="submit">Tambah Guru</button>
    </form>

    <!-- DAFTAR GURU -->
    <h3>Daftar Guru</h3>

    <form method="GET">
        <input type="text" name="search"
            placeholder="Cari nama atau NIP..."
            value="{{ request('search') }}">

        <button type="submit">Cari</button>
    </form>

    <br>

    <table border="1" cellpadding="8" width="100%">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Aksi</th>
        </tr>

        @foreach($teachers as $teacher)
        <tr>
            <td>{{ $teachers->firstItem() + $loop->index }}</td>
            <td>{{ $teacher->name }}</td>
            <td>{{ $teacher->nip }}</td>
            <td>{{ $teacher->email }}</td>
            <td>
                @if($teacher->gender == 'L')
                    Laki-laki
                @elseif($teacher->gender == 'P')
                    Perempuan
                @else
                    -
                @endif
            </td>

            <td>
                <!-- EDIT GURU -->
                <details>
                    <summary>Edit</summary>

                    <form action="{{ route('admin.teachers.update', $teacher->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <input type="text" name="name"
                            value="{{ $teacher->name }}" required>

                        <input type="email" name="email"
                            value="{{ $teacher->email }}" required>

                        <input type="text" name="nip"
                            value="{{ $teacher->nip }}" required>

                        <select name="gender" required>
                            <option value="">Pilih Gender</option>

                            <option value="L"
                                {{ $teacher->gender == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="P"
                                {{ $teacher->gender == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>

                        <button type="submit">
                            Simpan Perubahan
                        </button>
                    </form>
                </details>

                <!-- HAPUS GURU -->
                <form action="{{ route('admin.teachers.delete', $teacher->id) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus guru ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" style="background:#dc2626">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $teachers->links() }}

</div>

</body>
</html>
