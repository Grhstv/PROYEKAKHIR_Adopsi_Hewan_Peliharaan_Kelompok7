<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Services\LaporanService;
use Illuminate\Http\Request;

/** Laporan keseluruhan (admin). Petugas memakai controller turunan dengan jenis laporan operasional. */
class LaporanController extends Controller
{
    public function __construct(protected LaporanService $laporan) {}

    /** Jenis PDF yang boleh dicetak oleh area ini. */
    protected function jenisDiizinkan(): array
    {
        return ['adopsi', 'status', 'adopter', 'hewan', 'aktivitas', 'operasional'];
    }

    public function index(Request $request)
    {
        $request->validate(['dari' => ['nullable', 'date'], 'sampai' => ['nullable', 'date', 'after_or_equal:dari']]);
        [$dari, $sampai] = $this->laporan->periode($request);

        $adopsis = Adopsi::with(['user', 'hewan.kategori'])
            ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
            ->latest()->get();
        $mutations = HewanMutation::with('user')
            ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai))
            ->latest()->get();

        return view('admin.laporan.index', [
            'adopsis'    => $adopsis,
            'mutations'  => $mutations,
            'ringkasan'  => $this->laporan->ringkasanStatus($adopsis),
            'ringkasanHewan' => [
                'semua'       => Hewan::count(),
                'tersedia'    => Hewan::where('status', Hewan::TERSEDIA)->count(),
                'teradopsi'   => Hewan::where('status', Hewan::TERADOPSI)->count(),
                'ditambahkan' => $mutations->where('jenis', HewanMutation::DITAMBAHKAN)->count(),
                'dihapus'     => $mutations->where('jenis', HewanMutation::DIHAPUS)->count(),
            ],
            'jenisPdf'   => collect(LaporanService::JENIS)->only($this->jenisDiizinkan()),
            'periodeLabel' => $this->laporan->labelPeriode($dari, $sampai),
            'pdfAktif'   => LaporanService::tersedia(),
        ]);
    }

    public function pdf(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, $this->jenisDiizinkan(), true), 404);
        $request->validate(['dari' => ['nullable', 'date'], 'sampai' => ['nullable', 'date', 'after_or_equal:dari'], 'status' => ['nullable', 'string']]);

        [$judul, $kode] = LaporanService::JENIS[$jenis];
        [$dari, $sampai] = $this->laporan->periode($request);

        $log = ActivityLog::catat('laporan.cetak', 'Mencetak '.$judul.'.');

        $data = $this->laporan->data($jenis, $request) + [
            'judul'        => $judul,
            'jenis'        => $jenis,
            'nomor'        => $this->laporan->nomorLaporan($kode, $log?->id ?? 0),
            'periode'      => $this->laporan->labelPeriode($dari, $sampai),
            'dicetakOleh'  => $request->user()->name,
            'dicetakPada'  => now(),
        ];

        $view = match ($jenis) {
            'adopsi', 'status', 'operasional' => 'pdf.laporan-adopsi',
            'adopter'   => 'pdf.laporan-adopter',
            'hewan'     => 'pdf.laporan-hewan',
            'aktivitas' => 'pdf.laporan-aktivitas',
        };

        return $this->laporan->pdf($view, $data)->download('laporan-'.$jenis.'-'.now()->format('Ymd-His').'.pdf');
    }

    /** Bukti pengajuan / persetujuan adopsi (PDF F4). */
    public function bukti(Request $request, Adopsi $adopsi, string $tipe)
    {
        return $this->laporan->bukti($adopsi, $tipe, $request->user()->name);
    }
}
