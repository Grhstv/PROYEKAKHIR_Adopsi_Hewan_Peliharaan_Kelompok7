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
        Schema::create('pengajuan_penjuals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis_hewan', 150);
            $table->text('alasan');
            $table->text('pengalaman');
            $table->text('rencana_perawatan');
            $table->unsignedSmallInteger('jumlah_hewan');
            $table->boolean('konfirmasi_pemilik')->default(false);
            $table->string('status', 20)->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->unsignedInteger('terms_version')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->longText('terms_snapshot')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_penjuals');
    }
};
