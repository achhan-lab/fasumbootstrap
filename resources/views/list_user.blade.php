<!DOCTYPE html>
<html>
<head>
    <title>List User</title>
</head>
<body>
    <h1>Daftar User</h1>
    <p>
        <a href="{{ route('list.kategori') }}">Lihat List Kategori</a> |
        <a href="{{ route('user.create') }}">+ Tambah User</a>
    </p>

    @if(session('success'))
        <p><b>{{ session('success') }}</b></p>
    @endif

    @if($pengguna->isEmpty())
        <p>Tidak ada data user.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengguna as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->role }}</td>
                        <td>{{ $user->kontak }}</td>
                        <td>
                            <a href="{{ route('user.edit', $user->id) }}">Edit</a>
                            <form method="POST" action="{{ route('user.delete', $user->id) }}" style="display:inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
