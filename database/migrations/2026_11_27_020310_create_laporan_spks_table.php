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
        Schema::create('laporan_spks', function (Blueprint $table) {
            $table->id();
            
            // Informasi SPK
            $table->string('nomor_spk')->nullable();
            $table->date('tanggal_spk')->nullable();

            // Data laporan
            $table->string('nama');
            $table->string('kegiatan');
            $table->decimal('volume', 15, 2)->default(0);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->string('satuan');

            $table->timestamps();
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_spks');
    }
};
