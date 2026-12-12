<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_inspeksi');
            $table->enum('rem', ['baik', 'rusak'])->default('baik');
            $table->enum('ban', ['baik', 'rusak'])->default('baik');
            $table->enum('lampu', ['baik', 'rusak'])->default('baik');
            $table->enum('oli_mesin', ['baik', 'rusak'])->default('baik');
            $table->enum('air_radiator', ['baik', 'rusak'])->default('baik');
            $table->enum('surat_kendaraan', ['lengkap', 'tidak_lengkap'])->default('lengkap');
            $table->enum('status_kelaikan', ['layak_jalan', 'perlu_perbaikan'])->default('layak_jalan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_inspections');
    }
};