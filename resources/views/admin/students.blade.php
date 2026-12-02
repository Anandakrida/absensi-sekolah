<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<div class="content" style="margin-left:0">

    <h2>Data Siswa</h2>
    <br>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <h3>Tambah Siswa</h3>

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

        <input name="name" placeholder="Nama siswa" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input name="nis" placeholder="NIS" required>

        <select name="class_id" required>
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">
                    {{ $class->class_name }}
                </option>
            @endforeach
        </select>

        <select name="gender" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>

        <textarea name="address" placeholder="Alamat"></textarea>

        <button type="submit">Tambah Siswa</button>
    </form>

    <br>

    <h3>Daftar Siswa</h3>

    <form method="GET">
        <input name="search"
               placeholder="Cari nama atau NIS..."
               value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Email</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->nis }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->class_name }}</td>
            <td>
                <details>
                    <summary>Edit</summary>

                    <form action="{{ route('admin.students.update', $student->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <input name="name" value="{{ $student->name }}" required>
                        <input name="email" value="{{ $student->email }}" required>
                        <input name="nis" value="{{ $student->nis }}" required>

                        <select name="class_id" required>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ $student->class_id == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="gender" required>
                            <option value="L" {{ $student->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $student->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>

                        <textarea name="address">{{ $student->address }}</textarea>

                        <button type="submit">Simpan Perubahan</button>
                    </form>
                </details>

                <form action="{{ route('admin.students.delete', $student->id) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus siswa ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $students->links() }}

</div>

</body>
</html>