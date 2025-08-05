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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('id_booking');
            $table->foreignId('id_reservasi')->constrained('reservasis', 'id_reservasi')->onDelete('cascade');
            $table->datetime('tgl_buat');
            $table->date('tgl_booking');
            $table->enum('metode_pembayaran', ['Cash', 'Cash Tempo', 'KPR']);
            $table->enum('status_booking', ['pending', 'approved', 'cancelled', 'proses kpr', 'proses cash selesai', 'proses cash tempo selesai', 'proses KPR selesai'])->default('pending');
            $table->text('keterangan_b')->nullable();
            $table->timestamps();
            
            $table->index('id_reservasi');
            $table->index('status_booking');
            $table->index('metode_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};