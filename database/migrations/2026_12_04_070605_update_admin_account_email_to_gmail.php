<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_EMAIL = 'admin@adopsihewan.com';

    private const NEW_EMAIL = 'sleyerr1@gmail.com';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $oldAdmin = DB::table('users')->where('email', self::OLD_EMAIL);

        if (! $oldAdmin->exists()) {
            return;
        }

        if (DB::table('users')->where('email', self::NEW_EMAIL)->exists()) {
            throw new RuntimeException('Cannot rename the admin account because the new email already belongs to another user.');
        }

        $oldAdmin->update([
            'email' => self::NEW_EMAIL,
            'email_verified_at' => null,
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $newAdmin = DB::table('users')->where('email', self::NEW_EMAIL);

        if (! $newAdmin->exists()) {
            return;
        }

        if (DB::table('users')->where('email', self::OLD_EMAIL)->exists()) {
            throw new RuntimeException('Cannot restore the admin account email because the old email already belongs to another user.');
        }

        $newAdmin->update([
            'email' => self::OLD_EMAIL,
            'updated_at' => now(),
        ]);
    }
};
