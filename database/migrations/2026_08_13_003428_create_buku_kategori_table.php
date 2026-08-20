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
        Schema::create('buku_kategori', function (Blueprint $table) {

        //primary key
        $table->id();
        
        //relasi buku
        $table->unsignedBigInteger('id_buku');

        $table->foreign('id_buku')
        ->references('id_buku')
        ->on('buku')
        ->cascadeOnDelete();

        //relasi kategori
        $table->unsignedBigInteger('id_kategori');

        $table->foreign('id_kategori')
        ->references('id_kategori')
        ->on('kategori_buku')
        ->cascadeOnDelete();
        

        //cegah data kategori yang sama
        $table->unique(['id_buku', 'id_kategori']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku_kategori');
    }
};
