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
       Schema::create('panitia', function (Blueprint $table) {
    $table->id('id_panitia');
    $table->foreignId('id_akun')->constrained('akun', 'id_akun')->onDelete('cascade');
    
    // Cukup 1 baris saja untuk id_event yang nullable:
    $table->foreignId('id_event')->nullable()->constrained('event', 'id_event')->onDelete('cascade');
    
    $table->string('nama_panitia');
    $table->string('jabatan')->nullable();
    $table->string('no_hp', 20)->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panitia');
    }
};
