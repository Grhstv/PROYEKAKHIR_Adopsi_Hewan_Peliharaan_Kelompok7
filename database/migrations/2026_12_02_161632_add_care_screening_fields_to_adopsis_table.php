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
        Schema::table('adopsis', function (Blueprint $table) {
            $table->unsignedSmallInteger('jumlah_anggota_keluarga')->nullable()->after('pengalaman');
            $table->boolean('persetujuan_keluarga')->nullable()->after('jumlah_anggota_keluarga');
            $table->unsignedSmallInteger('jumlah_hewan_dipelihara')->nullable()->after('persetujuan_keluarga');
            $table->text('kesiapan_kebutuhan')->nullable()->after('jumlah_hewan_dipelihara');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adopsis', function (Blueprint $table) {
            $table->dropColumn([
                'jumlah_anggota_keluarga',
                'persetujuan_keluarga',
                'jumlah_hewan_dipelihara',
                'kesiapan_kebutuhan',
            ]);
        });
    }
};
