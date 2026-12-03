<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'aksi', 'deskripsi', 'subject_type', 'subject_id', 'ip_address'];

    /** Label tampilan untuk setiap jenis aksi. */
    public const AKSI = [
        'login' => 'Login',
        'logout' => 'Logout',
        'hewan.tambah' => 'Tambah hewan',
        'hewan.ubah' => 'Ubah hewan',
        'hewan.hapus' => 'Hapus hewan',
        'hewan.galeri' => 'Galeri hewan',
        'pengajuan.baru' => 'Pengajuan baru',
        'pengajuan.status' => 'Status pengajuan',
        'pengajuan.catatan' => 'Catatan pengajuan',
        'adopter.ubah' => 'Ubah data adopter',
        'role.ubah' => 'Ubah role pengguna',
        'pengguna.sandi' => 'Ubah kata sandi pengguna',
        'pengguna.hapus' => 'Hapus akun pengguna',
        'petugas.kelola' => 'Perubahan akun (riwayat lama)',
        'syarat.ubah' => 'Ubah syarat & ketentuan',
        'evaluasi.ubah' => 'Evaluasi pascaadopsi',
        'laporan.cetak' => 'Cetak laporan',
        'penitipan.baru' => 'Penitipan hewan baru',
        'penitipan.status' => 'Status penitipan hewan',
    ];

    /**
     * Mencatat aktivitas. Aman dipanggil dari mana saja; kegagalan pencatatan tidak boleh
     * menggagalkan proses utama.
     */
    public static function catat(string $aksi, string $deskripsi, ?Model $subject = null, ?User $user = null): ?self
    {
        try {
            $user ??= auth()->user();

            return static::create([
                'user_id' => $user?->id,
                'aksi' => $aksi,
                'deskripsi' => mb_substr($deskripsi, 0, 500),
                'subject_type' => $subject ? $subject::class : null,
                'subject_id' => $subject?->getKey(),
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCari(Builder $q, ?string $kata): Builder
    {
        if (! $kata) {
            return $q;
        }
        $pola = '%'.mb_strtolower($kata).'%';

        return $q->whereRaw('LOWER(deskripsi) LIKE ?', [$pola]);
    }

    public function getAksiLabelAttribute(): string
    {
        return self::AKSI[$this->aksi] ?? $this->aksi;
    }
}
