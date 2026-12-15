<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perawatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('aset')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->date('tanggal_perawatan')->index();
            $table->enum('kondisi_sebelum', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->enum('kondisi_sesudah', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->text('tindakan');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perawatan');
    }
};