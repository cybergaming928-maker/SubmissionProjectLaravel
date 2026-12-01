<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_buku', 20)->unique();
            $table->string('judul_buku');
            $table->string('kategori', 50);
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus'); // Menghapus tabel ketika migration di-rollback
    }
};
