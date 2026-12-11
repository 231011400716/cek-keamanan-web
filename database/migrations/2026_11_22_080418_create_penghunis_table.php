<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghunis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade');
            $table->string('nik', 20)->nullable();
            $table->string('kontak_darurat', 50)->nullable();
            $table->date('tanggal_masuk');
            $table->unsignedTinyInteger('tanggal_jatuh_tempo');
            $table->date('aktif_sampai');
            $table->unsignedInteger('uang_deposit')->default(0);
            $table->enum('status_huni', ['aktif', 'checkout'])->default('aktif');
            $table->date('tanggal_checkout')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghunis');
    }
};