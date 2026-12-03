<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adopter_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            // Informasi pribadi
            $table->string('nama_lengkap', 150)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kabupaten_kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Informasi kesiapan adopsi
            $table->string('jenis_tempat_tinggal', 30)->nullable();
            $table->string('status_kepemilikan', 30)->nullable();
            $table->unsignedSmallInteger('jumlah_anggota_keluarga')->nullable();
            $table->boolean('persetujuan_keluarga')->default(false);
            $table->string('pengalaman', 30)->nullable();
            $table->unsignedSmallInteger('jumlah_hewan_dipelihara')->nullable();
            $table->text('alasan_adopsi')->nullable();
            $table->text('kesiapan_kebutuhan')->nullable();
            $table->string('foto_lingkungan')->nullable(); // disimpan di disk privat

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adopter_profiles');
    }
};
