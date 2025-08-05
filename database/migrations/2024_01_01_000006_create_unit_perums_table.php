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
        Schema::create('unit_perums', function (Blueprint $table) {
            $table->id('id_unit');
            $table->foreignId('id_perum')->constrained('perums', 'id_perum')->onDelete('cascade');
            $table->foreignId('id_blok')->constrained('blok_perums', 'id_blok')->onDelete('cascade');
            $table->string('foto_unit')->nullable();
            $table->string('nomor');
            $table->string('type');
            $table->integer('luas_bangun');
            $table->integer('luas_tanah');
            $table->integer('kamar_mandi');
            $table->integer('kamar_tidur');
            $table->decimal('harga', 15, 2);
            $table->enum('status_unit', ['tersedia', 'booking', 'terjual'])->default('tersedia');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            $table->index(['id_perum', 'id_blok']);
            $table->index('status_unit');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_perums');
    }
};