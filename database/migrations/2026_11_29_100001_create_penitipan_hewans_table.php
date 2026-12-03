<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penitipan_hewans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $table->string('nama', 100);
            $table->string('ras', 100)->nullable();
            $table->string('jenis_kelamin', 10);
            $table->unsignedSmallInteger('umur_bulan');
            $table->string('warna', 50)->nullable();
            $table->text('deskripsi');
            $table->string('kesehatan', 500)->nullable();
            $table->boolean('sudah_vaksin')->default(false);
            $table->boolean('sudah_steril')->default(false);
            $table->text('alasan_titip');
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('menunggu')->index(); // menunggu | disetujui | ditolak | dibatalkan
            $table->string('catatan_petugas', 500)->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->foreignId('hewan_id')->nullable()->constrained('hewans')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('hewans', function (Blueprint $table) {
            $table->foreignId('pemilik_id')->nullable()->after('status')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('hewans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pemilik_id');
        });
        Schema::dropIfExists('penitipan_hewans');
    }
};
