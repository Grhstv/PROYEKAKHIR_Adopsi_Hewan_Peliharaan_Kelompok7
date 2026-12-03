<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hewans', function (Blueprint $table) {
            $table->string('tipe_iklan', 20)->default('gratis');
            $table->unsignedBigInteger('harga')->nullable();
            $table->string('lokasi', 150)->default('Lokasi belum diatur');
            $table->string('kontak_wa', 30)->nullable();
        });

        Schema::table('penitipan_hewans', function (Blueprint $table) {
            $table->string('tipe_iklan', 20)->default('gratis');
            $table->unsignedBigInteger('harga')->nullable();
            $table->string('lokasi', 150)->default('Lokasi belum diatur');
            $table->string('kontak_wa', 30)->nullable();
        });

        Schema::create('hewan_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hewan_id')->constrained('hewans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['hewan_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewan_likes');

        Schema::table('penitipan_hewans', function (Blueprint $table) {
            $table->dropColumn(['tipe_iklan', 'harga', 'lokasi', 'kontak_wa']);
        });

        Schema::table('hewans', function (Blueprint $table) {
            $table->dropColumn(['tipe_iklan', 'harga', 'lokasi', 'kontak_wa']);
        });
    }
};
