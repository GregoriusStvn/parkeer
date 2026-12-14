<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 32)->unique();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('tariff_id')->constrained('tariffs')->restrictOnDelete();
            $table->foreignId('parking_area_id')->constrained('parking_areas')->restrictOnDelete();
            $table->foreignId('petugas_masuk_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('petugas_keluar_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('waktu_masuk')->index();
            $table->timestamp('waktu_keluar')->nullable()->index();
            $table->unsignedInteger('tarif_per_jam_snapshot');
            $table->unsignedInteger('durasi_menit')->nullable();
            $table->unsignedInteger('durasi_jam')->nullable();
            $table->unsignedInteger('biaya_parkir')->default(0);
            $table->unsignedInteger('denda_karcis_hilang')->default(0);
            $table->boolean('karcis_hilang')->default(false);
            $table->unsignedInteger('biaya_total')->default(0);
            $table->string('metode_pembayaran', 20)->default('tunai');
            $table->unsignedInteger('uang_diterima')->nullable();
            $table->unsignedInteger('kembalian')->nullable();
            $table->string('status', 20)->default('masuk')->index();
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->index(['status', 'waktu_masuk']);
            $table->index(['status', 'waktu_keluar']);
            $table->index(['vehicle_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_transactions');
    }
};
