<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\User;
use Illuminate\Http\Request;

/** Daftar dan detail adopter. Petugas memakai controller turunan dengan data yang lebih terbatas. */
class AdopterController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->input('cari'));

        $adopters = User::role('adopter')
            ->with('adopterProfile')
            ->withCount('adopsis')
            ->when($cari !== '', function ($q) use ($cari) {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$pola])->orWhereRaw('LOWER(email) LIKE ?', [$pola]));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.adopter.index', compact('adopters', 'cari'));
    }

    public function show(User $user)
    {
        abort_unless($user->hasRole('adopter'), 404);

        return view('admin.adopter.show', [
            'user'    => $user,
            'profile' => $user->adopterProfile ?? new \App\Models\AdopterProfile(['user_id' => $user->id]),
            'adopsis' => $user->adopsis()->with('hewan')->latest()->get(),
            'ringkas' => $this->area() === 'petugas',
        ]);
    }
}
