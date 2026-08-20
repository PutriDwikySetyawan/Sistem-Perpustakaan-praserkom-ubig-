<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Authenticatable
{
    //nama table
    protected $table = 'anggota';

    //primary key
    protected $primaryKey = 'id_anggota';

    //tidak menggunakan timestamps
    public $timestamps = false;

    //kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_hp',
        'tanggal_bergabung',
        'id_role',
    ];

    //sembunyikan password
    protected $hidden = [
        'password',
    ];

    //relasi ke role
    public function role(): BelongsTo
    {
        return $this->belongsTo(
            Role::class,
            'id_role',
            'id_role'
        );
    }

    //relasi ke peminjaman
    public function peminjaman(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'id_anggota',
            'id_anggota'
        );
    }
}
