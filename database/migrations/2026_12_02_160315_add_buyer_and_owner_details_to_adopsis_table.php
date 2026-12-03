<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('adopsis', function (Blueprint $table) {
            $table->string('nama_lengkap', 150)->nullable()->after('hewan_id');
            $table->foreignId('pemilik_id')->nullable()->after('nama_lengkap')
                ->constrained('users')->nullOnDelete();
            $table->text('alamat')->nullable()->after('no_telepon');
        });

        DB::table('adopsis')->select(['id', 'hewan_id'])->orderBy('id')->chunkById(100, function ($adopsis): void {
            $pemilikIds = DB::table('hewans')
                ->whereIn('id', $adopsis->pluck('hewan_id'))
                ->whereNotNull('pemilik_id')
                ->pluck('pemilik_id', 'id');

            foreach ($adopsis as $adopsi) {
                if (isset($pemilikIds[$adopsi->hewan_id])) {
                    DB::table('adopsis')->where('id', $adopsi->id)
                        ->update(['pemilik_id' => $pemilikIds[$adopsi->hewan_id]]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adopsis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pemilik_id');
            $table->dropColumn(['nama_lengkap', 'alamat']);
        });
    }
};
