<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
            $table->string('nama_layanan_snapshot');
            $table->string('kategori_snapshot', 20); // kiloan | satuan
            $table->string('kecepatan_snapshot', 20)->nullable(); // reguler | ekspres | null
            $table->unsignedInteger('estimasi_jam_snapshot')->default(48);
            $table->unsignedInteger('harga_satuan_snapshot');
            $table->decimal('berat_awal', 8, 2)->nullable();
            $table->decimal('qty_final', 8, 2); // berat_bulat (kiloan) atau jumlah potong (satuan)
            $table->unsignedBigInteger('subtotal_snapshot');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
