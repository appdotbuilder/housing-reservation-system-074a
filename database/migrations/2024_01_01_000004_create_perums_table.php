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
        Schema::create('perums', function (Blueprint $table) {
            $table->id('id_perum');
            $table->string('nama_perum');
            $table->string('foto_perum')->nullable();
            $table->string('legalitas');
            $table->text('alamat');
            $table->text('maps')->nullable();
            $table->text('selling_point')->nullable();
            $table->text('pembayaran')->nullable()->comment('General payment info for the complex');
            $table->timestamps();
            
            $table->index('nama_perum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perums');
    }
};