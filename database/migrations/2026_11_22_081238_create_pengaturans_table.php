<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kos')->default('Kosan Piko');
            $table->unsignedTinyInteger('grace_period_hari')->default(3);
            $table->unsignedInteger('denda_per_hari')->default(10000);
            $table->string('info_rekening')->default('BCA 7120458910 a.n. Piko (Pemilik Kos)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};