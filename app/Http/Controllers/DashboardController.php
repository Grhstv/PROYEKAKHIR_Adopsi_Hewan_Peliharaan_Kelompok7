<?php

namespace App\Http\Controllers;

use App\Models\Adopsi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $landingRouteName = $user->landingRouteName();

        if ($landingRouteName !== 'dashboard') {
            return redirect()->route($landingRouteName);
        }

        $ringkasan = array_merge([
            Adopsi::MENUNGGU => 0,
            Adopsi::DISETUJUI => 0,
            Adopsi::DITOLAK => 0,
            Adopsi::DIBATALKAN => 0,
        ], $user->adopsis()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all());
        $terakhir = $user->adopsis()->with('hewan')->latest()->limit(5)->get();

        return view('dashboard', compact('ringkasan', 'terakhir'));
    }
}
