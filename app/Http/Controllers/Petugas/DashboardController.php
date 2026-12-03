<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('petugas.dashboard', [
            'totalHewan'     => Hewan::count(),
            'totalMenunggu'  => Adopsi::where('status', Adopsi::MENUNGGU)->count(),
            'totalDisetujui' => Adopsi::where('status', Adopsi::DISETUJUI)->count(),
            'totalDitolak'   => Adopsi::where('status', Adopsi::DITOLAK)->count(),
            'evaluasiTertunda' => AdopsiEvaluasi::whereIn('status', [AdopsiEvaluasi::MENUNGGU_PETUGAS, AdopsiEvaluasi::PERLU_TINDAK_LANJUT])->count(),
            'terbaru'        => Adopsi::with(['user', 'hewan'])->latest()->take(6)->get(),
            'aktivitas'      => ActivityLog::where('user_id', $request->user()->id)->latest()->take(8)->get(),
        ]);
    }
}
