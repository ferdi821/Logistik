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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('plat_nomor', 20)->unique();
        $table->string('merk_tipe', 100);
        $table->year('tahun_pembuatan');
        $table->integer('odometer_terakhir')->default(0);
        $table->enum('status', ['aktif', 'sedang_servis', 'nonaktif'])->default('aktif');
        $table->timestamps();
    });
}
};
