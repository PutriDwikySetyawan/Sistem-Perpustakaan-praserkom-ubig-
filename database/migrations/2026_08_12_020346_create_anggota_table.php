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
        Schema::create('anggota', function (Blueprint $table) {
        
        //primary key
        $table->id('id_anggota');

        //Data anggota
        $table->string('nama', 100);
        $table->text('alamat')->nullable();
        $table->string('no_hp', 15)->nullable();
        $table->date('tanggal_bergabung');

        //login
        $table->string('email', 150)->unique();
        $table->string('password');
        
        // foreign key role
        $table->unsignedBigInteger('id_role');

        //relasi ke role
        $table->foreign('id_role')
        ->references('id_role')
        ->on('role')
        ->cascadenOnUpdate()
        ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
