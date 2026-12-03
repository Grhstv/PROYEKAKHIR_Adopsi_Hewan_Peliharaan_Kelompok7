<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $hewans = $request->user()->hewans()
            ->with('kategori')
            ->latest()
            ->take(4)
            ->get();

        return view('penjual.dashboard', [
            'totalHewan' => $request->user()->hewans()->count(),
            'totalTersedia' => $request->user()->hewans()->where('status', Hewan::TERSEDIA)->count(),
            'totalPengajuan' => Adopsi::query()
                ->where('pemilik_id', $request->user()->id)
                ->where('status', Adopsi::MENUNGGU)
                ->count(),
            'hewans' => $hewans,
        ]);
    }
}
