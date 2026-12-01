<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // Menentukan kolom yang boleh diisi melalui form
    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'kategori',
    ];
}
