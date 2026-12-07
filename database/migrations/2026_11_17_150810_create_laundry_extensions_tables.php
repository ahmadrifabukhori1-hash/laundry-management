<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_jarak', function (Blueprint $table) {
            $table->id();
            $table->decimal('jarak_km', 6, 2)->unique();
            $table->unsignedInteger('biaya');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('klaim_ganti_rugi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_karyawan_snapshot');
            $table->string('shift_snapshot', 20);
            $table->dateTime('tanggal_klaim');
            $table->text('keterangan');
            $table->unsignedBigInteger('nominal_ganti_rugi');
            $table->timestamps();
        });

        Schema::create('pengaturan_laundry', function (Blueprint $table) {
            $table->id();
            $table->string('nama_laundry')->default('Laundry Kiloan');
            $table->text('alamat')->nullable();
            $table->string('no_telp', 30)->nullable();
            $table->string('jam_operasional')->default('07.00 - 21.00');
            $table->text('catatan_nota');
            $table->string('pin_otorisasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_laundry');
        Schema::dropIfExists('klaim_ganti_rugi');
        Schema::dropIfExists('tarif_jarak');
    }
};
