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
        Schema::create('peserta', function (Blueprint $table) {
    $table->id('id_peserta');
    $table->foreignId('id_akun')->unique()->constrained('akun', 'id_akun')->onDelete('cascade');
    $table->string('nama_lengkap');
    $table->string('nim', 20);
    $table->string('prodi');
    $table->string('kelas', 20)->nullable();
    $table->string('no_hp', 20)->nullable();
    $table->string('jenis_kelamin', 20)->nullable();
    $table->string('file_krs_ktm')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
