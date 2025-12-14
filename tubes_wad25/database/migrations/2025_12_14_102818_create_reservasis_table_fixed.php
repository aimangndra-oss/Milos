<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek dulu apakah tabel sudah ada (biar tidak error)
        if (!Schema::hasTable('reservasis_fixed')) {
            Schema::create('reservasis_fixed', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('nama_pemesan');
                $table->string('no_hp');
                $table->date('tanggal_reservasi');
                $table->time('jam_reservasi');
                $table->integer('jumlah_orang');
                $table->text('catatan')->nullable();
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis_fixed');
    }
};