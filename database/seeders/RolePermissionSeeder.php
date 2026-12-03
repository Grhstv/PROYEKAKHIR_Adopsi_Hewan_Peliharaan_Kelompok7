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
            'mengelola chat bantuan',
            'mendaftar program ambassador',
            'kelola pengumuman',
            'lihat detail adopter',
            'kelola petugas',
            'kelola pengajuan penjual',
            'kelola penitipan',
            'kelola evaluasi',
            'lihat laporan',
            'lihat aktivitas',
            'hapus hewan',
            'menjual hewan',
            'mengajukan jadi penjual',
        ];
        foreach ($semua as $nama) {
            Permission::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'lihat dashboard admin', 'kelola hewan', 'kelola kategori',
            'kelola pengajuan adopsi', 'kelola pengguna', 'kelola syarat dan ketentuan',
            'mengajukan adopsi', 'melihat riwayat adopsi sendiri', 'mengajukan jadi penjual',
            'verifikasi rescuer', 'mengelola chat bantuan', 'kelola pengumuman',
            'lihat detail adopter', 'kelola petugas', 'kelola pengajuan penjual',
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
            'mengajukan jadi penjual',
        ]);

        Role::firstOrCreate(['name' => 'rescuer', 'guard_name' => 'web'])
            ->syncPermissions([]);

        Role::firstOrCreate(['name' => 'pet_ambassador', 'guard_name' => 'web'])
            ->syncPermissions(['mengajukan adopsi', 'melihat riwayat adopsi sendiri', 'mendaftar program ambassador', 'mengajukan jadi penjual']);

        Role::firstOrCreate(['name' => 'penjual', 'guard_name' => 'web'])
            ->syncPermissions(['menjual hewan', 'mengajukan adopsi', 'melihat riwayat adopsi sendiri', 'mengajukan jadi penjual']);
    }
}
