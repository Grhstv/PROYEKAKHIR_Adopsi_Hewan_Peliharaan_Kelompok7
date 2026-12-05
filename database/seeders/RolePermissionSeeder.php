<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $semua = [
            'lihat dashboard admin',
            'kelola hewan',
            'kelola kategori',
            'kelola pengajuan adopsi',
            'kelola pengguna',
            'kelola syarat dan ketentuan',
            'mengajukan adopsi',
            'melihat riwayat adopsi sendiri',
            'verifikasi rescuer',
            'mengelola hewan rescuer sendiri',
            'kelola pengajuan rescuer sendiri',
            'mendaftar program ambassador',
            'kelola pengumuman',
            'lihat detail adopter',
            'kelola petugas',
            'kelola penitipan',
            'kelola evaluasi',
            'lihat laporan',
            'lihat aktivitas',
            'hapus hewan',
        ];
        foreach ($semua as $nama) {
            Permission::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'lihat dashboard admin', 'kelola hewan', 'kelola kategori',
            'kelola pengajuan adopsi', 'kelola pengguna', 'kelola syarat dan ketentuan',
            'mengajukan adopsi', 'melihat riwayat adopsi sendiri',
            'verifikasi rescuer', 'kelola pengumuman',
            'lihat detail adopter', 'kelola petugas',
            'kelola penitipan', 'kelola evaluasi', 'lihat laporan', 'lihat aktivitas',
            'hapus hewan',
        ]);

        // Petugas: staf shelter yang mengelola hewan dan memproses pengajuan, tanpa kategori/pengguna.
        $petugas = Role::firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
        $petugas->syncPermissions([
            'lihat dashboard admin', 'kelola hewan', 'kelola pengajuan adopsi',
            'lihat detail adopter', 'kelola penitipan', 'kelola evaluasi', 'lihat laporan',
        ]);

        $adopter = Role::firstOrCreate(['name' => 'adopter', 'guard_name' => 'web']);
        $adopter->syncPermissions([
            'mengajukan adopsi', 'melihat riwayat adopsi sendiri', 'mendaftar program ambassador',
        ]);

        Role::firstOrCreate(['name' => 'rescuer', 'guard_name' => 'web'])
            ->syncPermissions([
                'mengajukan adopsi',
                'melihat riwayat adopsi sendiri',
                'mendaftar program ambassador',
                'mengelola hewan rescuer sendiri',
                'kelola pengajuan rescuer sendiri',
            ]);

        Role::firstOrCreate(['name' => 'pet_ambassador', 'guard_name' => 'web'])
            ->syncPermissions(['mengajukan adopsi', 'melihat riwayat adopsi sendiri', 'mendaftar program ambassador']);

        // Keep legacy role records intact while revoking their retired capabilities.
        Role::query()->where('name', 'penjual')->get()->each(function (Role $role): void {
            $role->syncPermissions([]);
        });

        Permission::query()->where('name', 'mengelola chat bantuan')->delete();
    }
}
