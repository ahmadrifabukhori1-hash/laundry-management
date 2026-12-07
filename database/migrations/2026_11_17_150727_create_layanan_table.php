<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('kategori', 20)->default('kiloan'); // kiloan | satuan
            $table->string('kecepatan', 20)->nullable(); // reguler | ekspres | null (satuan)
            $table->unsignedInteger('estimasi_jam')->default(48);
            $table->unsignedInteger('harga');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
