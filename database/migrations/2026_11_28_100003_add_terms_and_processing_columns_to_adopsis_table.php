<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adopsis', function (Blueprint $table) {
            $table->unsignedInteger('terms_version')->nullable()->after('diproses_at');
            $table->timestamp('terms_accepted_at')->nullable()->after('terms_version');
            $table->boolean('terms_accepted')->default(false)->after('terms_accepted_at');
            $table->longText('terms_snapshot')->nullable()->after('terms_accepted');
            $table->foreignId('diproses_oleh')->nullable()->after('terms_snapshot')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('terms_and_conditions', function (Blueprint $table) {
            $table->unsignedInteger('version')->default(1)->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('terms_and_conditions', function (Blueprint $table) {
            $table->dropColumn('version');
        });

        Schema::table('adopsis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diproses_oleh');
            $table->dropColumn(['terms_version', 'terms_accepted_at', 'terms_accepted', 'terms_snapshot']);
        });
    }
};
