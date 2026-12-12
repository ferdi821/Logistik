<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tujuan', 150);
            $table->string('keperluan', 150)->nullable();
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali')->nullable();
            $table->integer('km_awal');
            $table->integer('km_akhir')->nullable();
            $table->enum('status_perjalanan', ['berlangsung', 'selesai'])->default('berlangsung');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_logs');
    }
};