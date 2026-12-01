<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $bukus = Buku::orderBy('judul_buku')->get();

        return view('buku.index', compact('bukus'));
    }

    // Menampilkan halaman tambah buku
    public function create()
    {
        return view('buku.create');
    }

    // Nomor 3 c Menyimpan data buku
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kode_buku' => 'required|string|unique:bukus,kode_buku',
            'judul_buku' => 'required|string',
            'kategori' => 'required|string',
        ]);

        // Menyimpan data ke database
        Buku::create([
            'kode_buku' => $request->kode_buku,
            'judul_buku' => $request->judul_buku,
            'kategori' => $request->kategori,
        ]);

        // Nomor 4 c Kembali ke halaman daftar buku
        return redirect('/buku')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
