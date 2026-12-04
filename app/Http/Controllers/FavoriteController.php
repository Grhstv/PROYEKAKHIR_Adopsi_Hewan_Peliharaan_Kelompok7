<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $hewans = $request->user()->favoriteHewans()
            ->inAdoptionCatalog()
            ->with('kategori')
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', compact('hewans'));
    }

    public function toggle(Request $request, Hewan $hewan): RedirectResponse
    {
        abort_unless($hewan->isInAdoptionCatalog(), 404);

        $request->user()->favoriteHewans()->toggle($hewan->id);

        return back()->with('success', 'Daftar sahabat favorit berhasil diperbarui.');
    }
}
