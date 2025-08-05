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
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id('id_reservasi');
            $table->foreignId('id_agen')->constrained('agens', 'id_agen')->onDelete('cascade');
            $table->foreignId('id_unit')->constrained('unit_perums', 'id_unit')->onDelete('cascade');
            $table->foreignId('id_klien')->constrained('kliens', 'id_klien')->onDelete('cascade');
            $table->datetime('tgl_buat');
            $table->date('tgl_reservasi');
            $table->time('jam_reservasi');
            $table->datetime('tgl_batal_reservasi')->nullable();
            $table->enum('status_reservasi', ['pending', 'confirmed', 'cancelled', 'sedang dalam proses KPR oleh agen'])->default('pending');
            $table->text('keterangan_r')->nullable();
            $table->timestamps();
            
            $table->index(['id_agen', 'tgl_reservasi']);
            $table->index(['id_unit', 'tgl_reservasi', 'jam_reservasi']);
            $table->index('status_reservasi');
            $table->unique(['id_unit', 'tgl_reservasi', 'jam_reservasi'], 'unique_unit_time_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};