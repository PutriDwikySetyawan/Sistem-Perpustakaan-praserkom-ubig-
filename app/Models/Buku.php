<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    // Nama tabel
    protected $table = 'buku';

    // Primary key
    protected $primaryKey = 'id_buku';

    // Tidak menggunakan timestamps
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'judul_buku_X',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];

    // Relasi ke kategori
    public function kategori(): BelongsToMany
    {
        return $this->belongsToMany(
            KategoriBuku::class,
            'buku_kategori',
            'id_buku',
            'id_kategori',
            'id_buku',
            'id_kategori'
        );
    }

    // Relasi ke peminjaman
    public function peminjaman(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'id_buku',
            'id_buku'
        );
    }

    // WAJIB ADA: biar Route Model Binding (Route::resource) pakai id_kategori,
    // bukan kolom "id" default Laravel. Tanpa ini, klik Edit/Hapus bakal error.
    public function getRouteKeyName()
{
    return 'id_buku';
}
}