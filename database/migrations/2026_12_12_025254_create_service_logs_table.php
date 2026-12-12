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
    Schema::create('service_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
        $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
        $table->date('tanggal_servis');
        $table->enum('jenis_servis', ['rutin', 'perbaikan_darurat']);
        $table->text('keluhan_atau_detail');
        $table->string('nama_bengkel', 100)->nullable();
        $table->bigInteger('biaya')->default(0);
        $table->string('foto_nota')->nullable();
        $table->enum('status_pengajuan', ['pending', 'disetujui', 'selesai', 'ditolak'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_logs');
    }
};
