<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset', 30)->unique();
            $table->string('nama_aset', 150)->index();
            $table->foreignId('kategori_aset_id')->constrained('kategori_aset')->onDelete('restrict');
            $table->foreignId('lokasi_id')->constrained('lokasi')->onDelete('restrict');
            $table->string('merk', 100)->nullable();
            $table->year('tahun_perolehan')->nullable();
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik')->index();
            $table->enum('status', ['tersedia', 'dipinjam', 'rusak', 'perawatan'])->default('tersedia')->index();
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};