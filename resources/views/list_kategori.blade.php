<!DOCTYPE html>
<html>
<head>
    <title>List Kategori</title>
</head>
<body>
    <h1>Daftar Kategori</h1>
    <p>
        <a href="{{ route('list.user') }}">Lihat List User</a> |
        <a href="{{ route('kategori.create') }}">+ Tambah Kategori</a>
    </p>

    @if(session('success'))
        <p><b>{{ session('success') }}</b></p>
    @endif

    @if($kategori->isEmpty())
        <p>Tidak ada data kategori.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Laporan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $index => $kat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $kat->nama }}</td>
                        <td>{{ $kat->deskripsi ?? '-' }}</td>
                        <td>{{ $kat->laporans->count() }}</td>
                        <td>
                            <a href="{{ route('kategori.edit', $kat->id) }}">Edit</a>
                            <form method="POST" action="{{ route('kategori.delete', $kat->id) }}" style="display:inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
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
