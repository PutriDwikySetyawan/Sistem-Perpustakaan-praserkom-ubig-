<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KategoriBuku extends Model
{
    // Nama tabel
    protected $table = 'kategori_buku';

    // Primary key
    protected $primaryKey = 'id_kategori';

    // Tidak menggunakan timestamps
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kategori',
    ];

    // Relasi ke buku
    public function buku(): BelongsToMany
    {
        return $this->belongsToMany(
            Buku::class,
            'buku_kategori',
            'id_kategori',
            'id_buku',
            'id_kategori',
            'id_buku'
        );
    }

    // WAJIB ADA: biar Route Model Binding (Route::resource) pakai id_kategori,
    // bukan kolom "id" default Laravel. Tanpa ini, klik Edit/Hapus bakal error.
    public function getRouteKeyName()
    {
        return 'id_kategori';
    }
}