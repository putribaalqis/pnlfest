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
        Schema::create('pendaftaran', function (Blueprint $table) {
    $table->id('id_pendaftaran');
    $table->foreignId('id_peserta')->constrained('peserta', 'id_peserta')->onDelete('cascade');
    $table->foreignId('id_cabang')->constrained('cabang_lomba', 'id_cabang')->onDelete('cascade');
    $table->date('tanggal_daftar');
    $table->string('status_pendaftaran')->default('menunggu');
    $table->text('keterangan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
