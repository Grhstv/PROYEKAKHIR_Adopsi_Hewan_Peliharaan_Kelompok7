<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\PengajuanPenjual;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Grafik pengajuan 6 bulan terakhir (dihitung di PHP agar netral terhadap jenis database).
        $awal = now()->startOfMonth()->subMonths(5);
        $perBulan = Adopsi::where('created_at', '>=', $awal)->pluck('created_at')
            ->countBy(fn ($t) => $t->format('Y-m'));
        $grafikPengajuan = collect(range(0, 5))->map(function ($i) use ($awal, $perBulan) {
            $bulan = $awal->copy()->addMonths($i);

            return ['label' => $bulan->translatedFormat('M Y'), 'total' => (int) ($perBulan[$bulan->format('Y-m')] ?? 0)];
        });

        return view('admin.dashboard', [
            'totalHewan' => Hewan::count(),
            'totalTersedia' => Hewan::tersedia()->count(),
            'totalTeradopsi' => Hewan::where('status', Hewan::TERADOPSI)->count(),
            'totalAdopter' => User::role('adopter')->count(),
            'totalPenjual' => User::role('penjual')->count(),
            'totalMenunggu' => Adopsi::where('status', Adopsi::MENUNGGU)->count(),
            'totalMenungguPenjual' => PengajuanPenjual::where('status', PengajuanPenjual::MENUNGGU)->count(),
            'grafikPengajuan' => $grafikPengajuan,
            'grafikKategori' => Kategori::withCount('hewans')->orderByDesc('hewans_count')->get(),
            'terbaru' => Adopsi::with(['user', 'hewan'])->where('status', Adopsi::MENUNGGU)->latest()->take(5)->get(),
            'aktivitas' => ActivityLog::with('user')->latest()->take(8)->get(),
        ]);
    }
}
