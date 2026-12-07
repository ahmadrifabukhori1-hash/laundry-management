<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan');
            $table->string('nama_pelanggan_snapshot');
            $table->string('no_hp_pelanggan_snapshot', 20)->nullable();

            $table->foreignId('karyawan_terima_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_karyawan_terima_snapshot');
            $table->string('shift_terima_snapshot', 20);

            $table->foreignId('karyawan_bayar_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_karyawan_bayar_snapshot')->nullable();

            $table->foreignId('karyawan_ambil_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_karyawan_ambil_snapshot')->nullable();

            $table->dateTime('tanggal_masuk');
            $table->dateTime('estimasi_selesai')->nullable();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->dateTime('tanggal_ambil')->nullable();

            $table->boolean('is_antar_jemput')->default(false);
            $table->text('alamat_antar_jemput')->nullable();
            $table->decimal('jarak_km', 6, 2)->nullable();
            $table->unsignedBigInteger('biaya_antar_jemput_snapshot')->default(0);

            $table->unsignedBigInteger('subtotal_items_snapshot')->default(0);
            $table->unsignedBigInteger('total_harga_snapshot')->default(0);
            $table->string('status', 20)->default('diterima');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
