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
        Schema::create('kliens', function (Blueprint $table) {
            $table->id('id_klien');
            $table->string('nama_klien');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->text('alamat');
            $table->string('foto_klien')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->timestamps();
            
            $table->index('username');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kliens');
    }
};