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
        Schema::create('agens', function (Blueprint $table) {
            $table->id('id_agen');
            $table->string('nama_agen');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->text('alamat');
            $table->string('foto_agen')->nullable();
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
        Schema::dropIfExists('agens');
    }
};