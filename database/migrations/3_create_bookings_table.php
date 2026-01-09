<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->string('nama_customer');
            $table->string('nik');

            // Relasi ke tabel mobil dan drivers
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');

            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('total_harga');
            $table->enum('status_pembayaran', ['pending', 'lunas'])->default('pending');
            $table->enum('status_booking', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->timestamps();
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
