<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /** Permission khusus admin (pengelola utama sistem). */
    public const ADMIN = [
        'lihat dashboard admin',
        'kelola hewan',
        'hapus hewan',
        'kelola kategori',
        'kelola adopter',
        'kelola pengajuan adopsi',
        'kelola pengajuan penjual',
        'kelola pengguna',
        'kelola syarat dan ketentuan',
        'lihat laporan keseluruhan',
        'lihat riwayat aktivitas',
        'kelola pengaturan sistem',
        'kelola evaluasi pascaadopsi',
        'lihat detail adopter',
        'verifikasi penitipan',
        'mengajukan adopsi',
        'melihat riwayat adopsi sendiri',
    ];

    public const ADOPTER = [
        'mengajukan adopsi',
        'melihat riwayat adopsi sendiri',
        'mengajukan jadi penjual',
        'kelola profil sendiri',
    ];

    public const PENJUAL = [
        'mengajukan adopsi',
        'melihat riwayat adopsi sendiri',
        'kelola profil sendiri',
        'melihat pengajuan masuk',
        'menjual hewan',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $semua = array_values(array_unique(array_merge(self::ADMIN, self::ADOPTER, self::PENJUAL)));
        foreach ($semua as $nama) {
            Permission::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
        }

        // Admin: seluruh hak pengelolaan sistem.
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(self::ADMIN);

        $adopter = Role::firstOrCreate(['name' => 'adopter', 'guard_name' => 'web']);
        $adopter->syncPermissions(self::ADOPTER);

        $penjual = Role::firstOrCreate(['name' => 'penjual', 'guard_name' => 'web']);
        $penjual->syncPermissions(self::PENJUAL);

        $legacyPetugasRole = Role::where('name', 'petugas')->where('guard_name', 'web')->first();
        if ($legacyPetugasRole) {
            foreach (User::role('petugas')->get() as $legacyUser) {
                $legacyUser->removeRole($legacyPetugasRole);

                if (! $legacyUser->hasAnyRole(['admin', 'adopter', 'penjual'])) {
                    $legacyUser->assignRole($adopter);
                }
            }

            $legacyPetugasRole->delete();
        }

        Permission::whereIn('name', [
            'kelola petugas',
            'lihat dashboard petugas',
            'verifikasi pengajuan',
            'lihat laporan operasional',
            'menitipkan hewan',
        ])->where('guard_name', 'web')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
