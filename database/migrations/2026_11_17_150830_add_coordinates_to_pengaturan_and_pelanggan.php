<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_laundry', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('tujuan_lat_snapshot', 10, 7)->nullable()->after('alamat_antar_jemput');
            $table->decimal('tujuan_lng_snapshot', 10, 7)->nullable()->after('tujuan_lat_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tujuan_lat_snapshot', 'tujuan_lng_snapshot']);
        });
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
        Schema::table('pengaturan_laundry', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
