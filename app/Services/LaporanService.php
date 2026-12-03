<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/** Penyusun data dan dokumen PDF laporan. Ukuran kertas: F4/Folio 215 x 330 mm. */
class LaporanService
{
    /** F4/Folio dalam satuan point (1 mm = 2,83465 pt). */
    public const KERTAS_F4 = [0, 0, 609.45, 935.43];

    /** Jenis => [judul, kode, hanya admin?] */
    public const JENIS = [
        'adopsi'    => ['Laporan Keseluruhan Adopsi', 'ADP', true],
        'status'    => ['Laporan Pengajuan Berdasarkan Status', 'STS', false],
        'adopter'   => ['Laporan Data Adopter', 'ADT', true],
        'hewan'     => ['Laporan Data Hewan', 'HWN', false],
        'aktivitas' => ['Laporan Aktivitas Admin dan Petugas', 'AKT', true],
        'operasional' => ['Laporan Operasional Petugas', 'OPR', false],
    ];

    public static function tersedia(): bool
    {
        return class_exists(\Barryvdh\DomPDF\Facade\Pdf::class);
    }

    /** @return array{0: ?CarbonImmutable, 1: ?CarbonImmutable} */
    public function periode(Request $request): array
    {
        $dari = $request->filled('dari') ? CarbonImmutable::parse($request->input('dari'))->startOfDay() : null;
        $sampai = $request->filled('sampai') ? CarbonImmutable::parse($request->input('sampai'))->endOfDay() : null;

        return [$dari, $sampai];
    }

    public function labelPeriode(?CarbonImmutable $dari, ?CarbonImmutable $sampai): string
    {
        if (! $dari && ! $sampai) {
            return 'Semua periode';
        }

        return ($dari?->translatedFormat('d F Y') ?? 'Awal').' s.d. '.($sampai?->translatedFormat('d F Y') ?? 'Sekarang');
    }

    /** Data per jenis laporan. */
    public function data(string $jenis, Request $request): array
    {
        [$dari, $sampai] = $this->periode($request);
        $status = $request->input('status');

        $adopsiQuery = fn () => Adopsi::with(['user', 'hewan.kategori', 'pemroses'])
            ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
            ->latest();

        return match ($jenis) {
            'adopsi', 'operasional' => [
                'adopsis'   => $adopsis = $adopsiQuery()->get(),
                'ringkasan' => $this->ringkasanStatus($adopsis),
            ],
            'status' => [
                'adopsis'   => $adopsis = $adopsiQuery()
                    ->when(in_array($status, [Adopsi::MENUNGGU, Adopsi::DISETUJUI, Adopsi::DITOLAK, Adopsi::DIBATALKAN], true),
                        fn ($q) => $q->where('status', $status))
                    ->get(),
                'ringkasan' => $this->ringkasanStatus($adopsis),
                'statusDipilih' => $status ?: 'semua',
            ],
            'adopter' => [
                'adopters' => User::role('adopter')->with('adopterProfile')->withCount('adopsis')
                    ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
                    ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
                    ->orderBy('name')->get(),
            ],
            'hewan' => [
                'hewans' => Hewan::with('kategori')
                    ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
                    ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
                    ->orderBy('nama')->get(),
                'mutations' => HewanMutation::with('user')
                    ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
                    ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
                    ->latest()->get(),
            ],
            'aktivitas' => [
                'logs' => ActivityLog::with('user')
                    ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
                    ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
                    ->latest('id')->limit(1000)->get(),
            ],
            default => abort(404),
        };
    }

    public function ringkasanStatus(Collection $adopsis): array
    {
        return [
            Adopsi::MENUNGGU    => $adopsis->where('status', Adopsi::MENUNGGU)->count(),
            Adopsi::DISETUJUI   => $adopsis->where('status', Adopsi::DISETUJUI)->count(),
            Adopsi::DITOLAK     => $adopsis->where('status', Adopsi::DITOLAK)->count(),
            Adopsi::DIBATALKAN  => $adopsis->where('status', Adopsi::DIBATALKAN)->count(),
        ];
    }

    /** Nomor laporan unik; urutan diambil dari id catatan aktivitas cetak. */
    public function nomorLaporan(string $kode, int $urut): string
    {
        return sprintf('LAP/%s/%s/%04d', $kode, now()->format('Ymd'), $urut);
    }

    /**
     * Membuat PDF F4 dari view. Memerlukan paket barryvdh/laravel-dompdf.
     *
     * @param  array<string, mixed>  $data
     */
    public function pdf(string $view, array $data): \Barryvdh\DomPDF\PDF
    {
        abort_unless(self::tersedia(), 503, 'Fitur PDF belum aktif: jalankan "composer require barryvdh/laravel-dompdf".');

        return \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data)
            ->setPaper(self::KERTAS_F4)
            ->setOption(['isRemoteEnabled' => false, 'defaultFont' => 'DejaVu Sans']);
    }

    /**
     * Bukti pengajuan atau bukti persetujuan untuk satu pengajuan adopsi.
     * Pemeriksaan hak akses (pemilik/staf) dilakukan di route/controller pemanggil.
     */
    public function bukti(Adopsi $adopsi, string $tipe, string $dicetakOleh)
    {
        abort_unless(in_array($tipe, ['pengajuan', 'persetujuan'], true), 404);
        abort_if($tipe === 'persetujuan' && $adopsi->status !== Adopsi::DISETUJUI, 404);

        $adopsi->loadMissing(['user.adopterProfile', 'hewan.kategori', 'pemroses']);
        $judul = $tipe === 'pengajuan' ? 'Bukti Pengajuan Adopsi' : 'Bukti Persetujuan Adopsi';

        $log = ActivityLog::catat('laporan.cetak', 'Mencetak '.$judul.' '.$adopsi->nomor.'.', $adopsi);

        return $this->pdf('pdf.bukti-adopsi', [
            'judul'       => $judul,
            'tipe'        => $tipe,
            'adopsi'      => $adopsi,
            'nomor'       => $this->nomorLaporan($tipe === 'pengajuan' ? 'BPA' : 'BPS', $log?->id ?? 0),
            'dicetakOleh' => $dicetakOleh,
            'dicetakPada' => now(),
        ])->download('bukti-'.$tipe.'-'.str_replace('/', '-', $adopsi->nomor).'.pdf');
    }
}
