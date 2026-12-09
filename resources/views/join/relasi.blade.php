@extends('layouts.app')
@section('judul', 'Eager Loading Relasi Eloquent')
@section('isi')
<table>
    <tr><th>No</th><th>Anggota</th><th>Buku</th><th>Tanggal</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->anggota->nama }}</td>
        <td>{{ $row->buku->judul }}</td>
        <td>{{ $row->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>
@endsection