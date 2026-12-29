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
       Schema::create('akun', function (Blueprint $table) {
    $table->id('id_akun');
    $table->foreignId('id_role')->constrained('role', 'id_role')->onDelete('cascade');
    $table->string('username')->unique();
    $table->string('email')->unique();
    $table->string('password');
    $table->string('status')->default('aktif');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akun');
    }
};
