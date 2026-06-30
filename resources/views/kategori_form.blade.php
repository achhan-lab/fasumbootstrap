<!DOCTYPE html>
<html>
<head>
    <title>{{ $kategori ? 'Edit Kategori' : 'Tambah Kategori' }}</title>
</head>
<body>
    <h1>{{ $kategori ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>
    <p><a href="{{ route('list.kategori') }}">Kembali ke daftar</a></p>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $kategori ? route('kategori.update', $kategori->id) : route('kategori.store') }}">
        @csrf

        <p>
            <label>Nama Kategori:</label><br>
            <input type="text" name="nama" value="{{ old('nama', $kategori?->nama) }}">
        </p>

        <p>
            <label>Deskripsi:</label><br>
            <textarea name="deskripsi" rows="3" cols="40">{{ old('deskripsi', $kategori?->deskripsi) }}</textarea>
        </p>

        <p>
            <button type="submit">{{ $kategori ? 'Update' : 'Simpan' }}</button>
        </p>
    </form>
</body>
</html>
