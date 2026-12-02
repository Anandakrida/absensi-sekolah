
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manajemen Akun</title>
<link rel="stylesheet" href="{{ asset('css/index.css') }}?v=3">

<style>
.account-tabs {
    display: flex;
    gap: 10px;
    margin: 20px 0;
}

.account-tabs button {
    padding: 10px 22px;
    border: none;
    border-radius: 8px;
    background: #e5e7eb;
    color: #333;
    cursor: pointer;
    font-weight: 600;
}

.account-tabs button.active {
    background: #2563eb;
    color: white;
}

.account-panel {
    display: none;
}

.account-panel.active {
    display: block;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #f3f4f6;
}

.account-action form {
    margin-bottom: 8px;
}

@media(max-width:600px) {
    .account-tabs button {
        flex: 1;
    }
}
</style>
</head>

<body>

<div class="content">

    <h2>Manajemen Akun</h2>

    <a href="{{ route('admin.dashboard') }}">Kembali</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('admin.accounts') }}">
        <input
            type="text"
            name="search"
            placeholder="Cari nama atau email..."
            value="{{ $search }}"
        >
        <button type="submit">Cari</button>

        @if($search)
            <a href="{{ route('admin.accounts') }}">Reset</a>
        @endif
    </form>

    <!-- TOMBOL PILIH AKUN -->

    <div class="account-tabs">
        <button type="button"
                class="active"
                onclick="showAccount('guru', this)">
            Akun Guru
        </button>

        <button type="button"
                onclick="showAccount('murid', this)">
            Akun Murid
        </button>
    </div>

    <!-- ================= AKUN GURU ================= -->

    <div id="panel-guru" class="account-panel active">

        <h3>Daftar Akun Guru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teachers as $account)
                        <tr>
                            <td>{{ $teachers->firstItem() + $loop->index }}</td>
                            <td>{{ $account->name }}</td>
                            <td>{{ $account->email }}</td>
                            <td>
                                {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>
                            <td class="account-action">
                                <form method="POST"
                                      action="{{ route('admin.accounts.status', $account->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <details>
                                    <summary>Ubah Password</summary>

                                    <form method="POST"
                                          action="{{ route('admin.accounts.password', $account->id) }}">
                                        @csrf
                                        @method('PUT')

                                        <input type="password"
                                               name="password"
                                               placeholder="Password baru"
                                               required>

                                        <input type="password"
                                               name="password_confirmation"
                                               placeholder="Konfirmasi password"
                                               required>

                                        <button type="submit">Simpan Password</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center">
                                Tidak ada akun guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $teachers->links() }}

    </div>

    <!-- ================= AKUN MURID ================= -->

    <div id="panel-murid" class="account-panel">

        <h3>Daftar Akun Murid</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Murid</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $account)
                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>
                            <td>{{ $account->name }}</td>
                            <td>{{ $account->email }}</td>
                            <td>
                                {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>
                            <td class="account-action">
                                <form method="POST"
                                      action="{{ route('admin.accounts.status', $account->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <details>
                                    <summary>Ubah Password</summary>

                                    <form method="POST"
                                          action="{{ route('admin.accounts.password', $account->id) }}">
                                        @csrf
                                        @method('PUT')

                                        <input type="password"
                                               name="password"
                                               placeholder="Password baru"
                                               required>

                                        <input type="password"
                                               name="password_confirmation"
                                               placeholder="Konfirmasi password"
                                               required>

                                        <button type="submit">Simpan Password</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center">
                                Tidak ada akun murid.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $students->links() }}

    </div>

</div>

<script>
function showAccount(type, button) {
    document.querySelectorAll('.account-panel').forEach(panel => {
        panel.classList.remove('active');
    });

    document.querySelectorAll('.account-tabs button').forEach(tab => {
        tab.classList.remove('active');
    });

    document.getElementById('panel-' + type).classList.add('active');
    button.classList.add('active');
}
</script>

</body>
</html>
