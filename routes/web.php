
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel 13!';
});

// Arrow function
Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

// Parameter opsional
Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});

// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});

Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->whereNumber('id');

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

// Route view
Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');

// Group admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Admin')
        ->name('dashboard');

    Route::get('/pengaturan', fn () => 'Pengaturan Admin')
        ->name('pengaturan');
});

Route::redirect('/beranda', '/');

// Route produk
Route::get('/products', [ProdukController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', function ($id) {
    return 'Produk @' . $id;
})->whereNumber('id')->name('products.show');

// Fallback
Route::fallback(function () {
    return response('Halaman tidak ditemukan (kustom).', 404);
});

Route::get('/jurusan', [JurusanController::class, 'index']);

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');
    
Route::get('/jurusan/{id}', [JurusanController::class, 'show']);


// Route Jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{jurusan}/edit',
    [JurusanController::class, 'edit'])
    ->name('jurusan.edit');
    
Route::put('/jurusan/{jurusan}',
    [JurusanController::class, 'update'])
    ->name('jurusan.update');

// Route Mata Kuliah

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->whereNumber('id')
    ->name('matakuliah.show');

// Route Buku
Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');

Route::get('/buku/create', [BukuController::class, 'create'])
    ->name('buku.create');

Route::post('/buku', [BukuController::class, 'store'])
    ->name('buku.store');

// Route Join    
Route::get('/', fn () => redirect('/inner'));

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});