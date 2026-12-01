<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>

    <h1>Form Tambah Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div>
            <label>Kode Buku</label><br>
            <input type="text" name="kode_buku"
                value="{{ old('kode_buku') }}">

            @error('kode_buku')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Judul Buku</label><br>
            <input type="text" name="judul_buku"
                value="{{ old('judul_buku') }}">

            @error('judul_buku')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="">-- Pilih Kategori --</option>

                @foreach (['Fiksi', 'Non Fiksi', 'Pendidikan', 'Teknologi', 'Sejarah', 'Ekonomi', 'Komik'] as $kategori)
                    <option value="{{ $kategori }}"
                        {{ old('kategori') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            @error('kategori')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan Buku</button>

        <a href="{{ url('/buku') }}">Kembali</a>
    </form>

</body>
</html>
