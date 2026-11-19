
<h1>Detail Jurusan</h1>

<p>ID Jurusan: {{ $jurusan->id }}</p>

<p>Kode Jurusan: {{ $jurusan->kode }}</p>

<p>Nama Jurusan: {{ $jurusan->nama }}</p>

<p>Waktu Dibuat: {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>

<a href="{{ url('/jurusan') }}">Kembali ke Daftar Jurusan</a>
