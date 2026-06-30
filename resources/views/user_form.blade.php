<!DOCTYPE html>
<html>
<head>
    <title>{{ $user ? 'Edit User' : 'Tambah User' }}</title>
</head>
<body>
    <h1>{{ $user ? 'Edit User' : 'Tambah User' }}</h1>
    <p><a href="{{ route('list.user') }}">Kembali ke daftar</a></p>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $user ? route('user.update', $user->id) : route('user.store') }}">
        @csrf

        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="{{ old('nama', $user?->nama) }}">
        </p>

        <p>
            <label>Username:</label><br>
            <input type="text" name="username" value="{{ old('username', $user?->username) }}">
        </p>

        <p>
            <label>Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}:</label><br>
            <input type="password" name="password">
        </p>

        <p>
            <label>Role:</label><br>
            <select name="role">
                <option value="pelapor" {{ old('role', $user?->role) == 'pelapor' ? 'selected' : '' }}>Pelapor</option>
                <option value="admin" {{ old('role', $user?->role) == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </p>

        <p>
            <label>Kontak:</label><br>
            <input type="text" name="kontak" value="{{ old('kontak', $user?->kontak) }}">
        </p>

        <p>
            <button type="submit">{{ $user ? 'Update' : 'Simpan' }}</button>
        </p>
    </form>
</body>
</html>
