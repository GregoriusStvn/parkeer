<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi', 120);
            $table->string('alamat_lokasi', 255);
            $table->string('telepon_lokasi', 30)->nullable();
            $table->unsignedInteger('denda_karcis_hilang')->default(20000);
            $table->unsignedSmallInteger('grace_period_menit')->default(10);
            $table->text('catatan_karcis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_settings');
    }
};
