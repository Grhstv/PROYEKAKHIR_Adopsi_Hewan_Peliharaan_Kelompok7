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
        Schema::create('rescuer_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('account_type', 20);
            $table->string('ktp_photo_path');
            $table->string('selfie_ktp_path');
            $table->text('animal_location_address');
            $table->string('facility_media_path');
            $table->string('whatsapp', 25);
            $table->boolean('accepted_nonprofit_terms')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();
            $table->string('status', 30)->default('pending_verification')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::table('hewans', function (Blueprint $table) {
            $table->foreignId('rescuer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('karakter', 500)->nullable();
            $table->unsignedBigInteger('adoption_fee')->default(0);
            $table->string('moderation_status', 20)->default('approved')->index();
            $table->string('moderation_reason', 500)->nullable();
        });

        Schema::table('adopsis', function (Blueprint $table) {
            $table->unsignedBigInteger('adoption_fee')->default(0);
            $table->string('fee_status', 25)->default('not_required')->index();
            $table->string('payment_reference')->nullable();
            $table->string('referral_code', 24)->nullable()->index();
            $table->timestamp('received_at')->nullable();
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hewan_id')->constrained('hewans')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'hewan_id']);
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adopter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rescuer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('hewan_id')->nullable()->constrained('hewans')->nullOnDelete();
            $table->boolean('is_admin_support')->default(false);
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
            $table->index(['adopter_id', 'rescuer_id', 'hewan_id']);
            $table->unique(['adopter_id', 'rescuer_id', 'hewan_id'], 'conversations_participants_pet_unique');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 25)->default('text');
            $table->text('body')->nullable();
            $table->string('attachment_path')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['conversation_id', 'created_at']);
        });

        Schema::create('ambassador_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('referral_code', 24)->unique();
            $table->string('payout_method', 30);
            $table->text('payout_details');
            $table->string('social_url', 500);
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedInteger('reward_points')->default(0);
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 150);
            $table->text('body');
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('adoption_fee_disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adopsi_id')->unique()->constrained('adopsis')->cascadeOnDelete();
            $table->foreignId('opened_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('status', 20)->default('pending')->index();
            $table->string('decision', 20)->nullable();
            $table->text('resolution')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoption_fee_disputes');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('ambassador_profiles');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('favorites');

        Schema::table('adopsis', function (Blueprint $table) {
            $table->dropColumn(['adoption_fee', 'fee_status', 'payment_reference', 'referral_code', 'received_at']);
        });

        Schema::table('hewans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rescuer_id');
            $table->dropColumn(['karakter', 'adoption_fee', 'moderation_status', 'moderation_reason']);
        });

        Schema::dropIfExists('rescuer_applications');
    }
};
