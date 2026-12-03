<?php

namespace App\Http\Controllers;

use App\Models\Adopsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Titik masuk /dashboard: mengarahkan setiap role ke dashboard miliknya. */
class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('penjual')) {
            return view('penjual.dashboard', [
                'totalHewan' => $user->hewans()->count(),
                'totalTersedia' => $user->hewans()->where('status', 'tersedia')->count(),
                'totalPengajuan' => Adopsi::where('pemilik_id', $user->id)->where('status', Adopsi::MENUNGGU)->count(),
                'hewans' => $user->hewans()->with('kategori')->latest()->take(4)->get(),
            ]);
        }

        return view('dashboard', [
            'sellerApplication' => $user->pengajuanPenjuals()->latest()->first(),
            'hasAdoptionApplications' => $user->adopsis()->exists(),
        ]);
    }
}
