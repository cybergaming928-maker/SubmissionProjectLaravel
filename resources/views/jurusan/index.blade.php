
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
</head>
<body>

    <h1>Data Jurusan</h1>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    {{-- Tombol tambah jurusan --}}
    <a href="{{ route('jurusan.create') }}">
        Tambah Jurusan
    </a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Dibuat</th>
                <th>Detail</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->kode }}</td>
                    <td>{{ $j->nama }}</td>
                    <td>{{ $j->jenjang ?? '-' }}</td>
                    <td>{{ $j->akreditasi ?? '-' }}</td>
                    <td>{{ $j->keterangan ?? '-' }}</td>
                    <td>{{ $j->created_at->format('d-m-Y H:i') }}</td>

                    {{-- Tombol Detail --}}
                    <td>
                        <a href="{{ url('/jurusan/' . $j->id) }}">
                            Detail
                        </a>
                    </td>

                    {{-- Tombol Ubah --}}
                    <td>
                        <a href="{{ route('jurusan.edit', $j->id) }}">
                            Ubah
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        Belum ada data jurusan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
