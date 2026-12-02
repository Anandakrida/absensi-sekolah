<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<div class="content" style="margin-left:0">

    <h2>Data Kelas</h2>
    <br>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <h3>Tambah Kelas</h3>

    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf

        <input name="class_name" placeholder="Nama kelas" required>
        <input name="major" placeholder="Jurusan">

        <button type="submit">Tambah Kelas</button>
    </form>

    <br>

    <h3>Daftar Kelas</h3>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>No</th>
            <th>Nama Kelas</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        @foreach($classes as $class)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $class->class_name }}</td>

            <td>{{ $class->major }}</td>

            <td>
                <form action="{{ route('admin.classes.update', $class->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <input name="class_name"
                           value="{{ $class->class_name }}" required>

                    <input name="major"
                           value="{{ $class->major }}">

                    <button type="submit">Edit</button>
                </form>

                <form action="{{ route('admin.classes.delete', $class->id) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus kelas ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>