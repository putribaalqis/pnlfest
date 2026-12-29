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
        Schema::create('cabang_lomba', function (Blueprint $table) {
    $table->id('id_cabang');
    $table->foreignId('id_event')->constrained('event', 'id_event')->onDelete('cascade');
    $table->string('nama_cabang');
    $table->text('deskripsi')->nullable();
    $table->unsignedInteger('kuota')->default(0);
    $table->date('batas_daftar')->nullable();
    $table->string('status')->default('buka');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabang_lomba');
    }
};
