<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    // Nama tabel
    protected $table = 'peminjaman';

    // Primary key
    protected $primaryKey = 'id_peminjaman';

    // Tidak menggunakan timestamps
    public $timestamps = false;

    // Kolom yang boleh diisi
    protected $fillable = [
    'id_anggota',
    'id_buku',
    'tanggal_pinjam',
    'tanggal_kembali',
    'status',
];

    // Relasi ke anggota
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(
            Anggota::class,
            'id_anggota',
            'id_anggota'
        );
    }

    // Relasi ke buku
    public function buku(): BelongsTo
    {
        return $this->belongsTo(
            Buku::class,
            'id_buku',
            'id_buku'
        );
    }

     // WAJIB ADA: biar Route Model Binding (buku.show, update, destroy)
    // pakai kolom id_peminjaman, bukan "id" default Laravel
    public function getRouteKeyName()
    {
        return 'id_peminjaman';
    }
}