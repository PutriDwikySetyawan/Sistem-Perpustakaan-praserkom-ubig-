<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {

        //primary key
            $table->id('id_peminjaman');

        //relasi anggota
            $table->unsignedBigInteger('id_anggota');

            $table->foreign('id_anggota')
            ->references('id_anggota')
            ->on('anggota')
            ->cascadeOnDelete()
            ->restrictOnDelete();

        //relasi buku
        $table->unsignedBigInteger('id_buku');

        $table->foreign('id_buku')
        ->references('id_buku')
        ->on('buku')
        ->cascadeOnDelete()
        ->restrictOnDelete();

        //tanggal pinjam
        $table->date('tanggal_pinjam');

        //tanggal kembali
        $table->date('tanggal_kembali')->nullable();

        //status peminjaman
        $table->enum('status', [
            'Dipinjam',
            'Dikembalikan'
        ])->default('Dipinjam');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
