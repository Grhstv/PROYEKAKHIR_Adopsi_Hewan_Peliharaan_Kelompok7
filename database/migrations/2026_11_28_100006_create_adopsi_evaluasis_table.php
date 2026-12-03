<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adopsi_evaluasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adopsi_id')->constrained('adopsis')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->date('jadwal_at');
            $table->string('status', 30)->default('dijadwalkan')->index(); // dijadwalkan | menunggu_petugas | perlu_tindak_lanjut | selesai
            $table->text('laporan_adopter')->nullable();
            $table->timestamp('dilaporkan_at')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dievaluasi_at')->nullable();
            $table->timestamps();

            $table->index(['adopsi_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adopsi_evaluasis');
    }
};
