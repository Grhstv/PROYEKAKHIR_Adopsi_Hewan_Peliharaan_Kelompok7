<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Hewan extends Model
{
    public const TERSEDIA = 'tersedia';

    public const TERADOPSI = 'teradopsi';

    public const GRATIS = 'gratis';

    public const BERBAYAR = 'berbayar';

    // Nama tabel eksplisit karena "hewan" tidak mengikuti aturan jamak bahasa Inggris.
    protected $table = 'hewans';

    protected $attributes = [
        'tipe_iklan' => self::GRATIS,
        'lokasi' => 'Lokasi belum diatur',
    ];

    protected $fillable = [
        'kategori_id', 'nama', 'ras', 'jenis_kelamin', 'umur_bulan', 'warna',
        'deskripsi', 'kesehatan', 'sudah_vaksin', 'sudah_steril', 'tipe_iklan',
        'harga', 'lokasi', 'kontak_wa', 'foto', 'foto_url', 'status', 'pemilik_id',
    ];

    protected function casts(): array
    {
        return [
            'sudah_vaksin' => 'boolean',
            'sudah_steril' => 'boolean',
            'umur_bulan' => 'integer',
            'harga' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function adopsis(): HasMany
    {
        return $this->hasMany(Adopsi::class);
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'hewan_likes')->withTimestamps();
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(HewanFoto::class)->orderBy('urutan')->orderBy('id');
    }

    /* ---------- Scope ---------- */

    public function scopeTersedia(Builder $q): Builder
    {
        return $q->where('status', self::TERSEDIA);
    }

    public function scopeDenganInfoMarketplace(Builder $query, ?int $userId): Builder
    {
        return $query
            ->withCount('likes')
            ->withExists([
                'likes as disukai_oleh_saya' => fn (Builder $likes) => $likes->where('users.id', $userId ?? 0),
            ]);
    }

    /** Pencarian nama/ras tanpa peduli huruf besar-kecil (aman untuk MySQL dan PostgreSQL), memakai binding. */
    public function scopeCari(Builder $q, ?string $kata): Builder
    {
        if (! $kata) {
            return $q;
        }
        $pola = '%'.mb_strtolower($kata).'%';

        return $q->where(function (Builder $w) use ($pola) {
            $w->whereRaw('LOWER(nama) LIKE ?', [$pola])
                ->orWhereRaw('LOWER(ras) LIKE ?', [$pola]);
        });
    }

    /* ---------- Accessor ---------- */

    /** Foto asli (upload atau URL); null jika tidak ada. */
    protected function fotoAsli(): Attribute
    {
        return Attribute::make(get: function () {
            if ($this->foto) {
                return Storage::disk('public')->url($this->foto);
            }

            return $this->foto_url ?: null;
        });
    }

    /** Foto untuk ditampilkan; jika kosong dipakai gambar SVG pengganti (tanpa request luar). */
    protected function fotoSrc(): Attribute
    {
        return Attribute::make(get: function () {
            if ($asli = $this->foto_asli) {
                return $asli;
            }

            $teks = htmlspecialchars((string) $this->nama, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400">'
                 .'<rect width="100%" height="100%" fill="#e2e8f0"/>'
                 .'<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" '
                 .'font-family="sans-serif" font-size="34" fill="#64748b">'.$teks.'</text></svg>';

            return 'data:image/svg+xml;charset=UTF-8,'.rawurlencode($svg);
        });
    }

    protected function nomorWhatsapp(): Attribute
    {
        return Attribute::make(get: function (): string {
            $nomor = $this->kontak_wa ?: config('contact.admin_whatsapp', '6285704774782');
            $angka = preg_replace('/\D+/', '', $nomor) ?? '';

            if (str_starts_with($angka, '0')) {
                return '62'.substr($angka, 1);
            }

            return $angka !== '' ? $angka : '6285704774782';
        });
    }

    protected function umurLabel(): Attribute
    {
        return Attribute::make(get: function () {
            $tahun = intdiv($this->umur_bulan, 12);
            $bulan = $this->umur_bulan % 12;
            $bagian = [];
            if ($tahun > 0) {
                $bagian[] = $tahun.' tahun';
            }
            if ($bulan > 0 || $tahun === 0) {
                $bagian[] = $bulan.' bulan';
            }

            return implode(' ', $bagian);
        });
    }
}
