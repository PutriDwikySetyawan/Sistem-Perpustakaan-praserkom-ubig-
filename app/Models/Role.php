<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    //nama tabel
    protected $table = 'role';

    //primary key
    protected $primaryKey = 'id_role';

    //tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    //kolom yang boleh diisi
    protected $fillable = [
        'nama_role',
    ];

    //relasi ke anggota
    public function anggota(): HasMany
    {
        return $this->hasMany(
            Anggota::class,
            'id_role',
            'id_role'
        );
    }
}
