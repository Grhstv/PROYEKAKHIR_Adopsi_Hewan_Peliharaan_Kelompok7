<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\User;
use App\Notifications\HewanDisukaiNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HewanLikeController extends Controller
{
    public function store(Request $request, Hewan $hewan): RedirectResponse
    {
        abort_unless($hewan->isInAdoptionCatalog(), 404);
        abort_unless($hewan->status === Hewan::TERSEDIA, 404);
        abort_if($hewan->pemilik_id === $request->user()->id, 403);

        $hasil = $hewan->likes()->syncWithoutDetaching([$request->user()->id]);

        if ($hasil['attached'] !== []) {
            $penerima = $hewan->pemilik ?? User::role('admin')->get();
            Notifikasi::kirim($penerima, new HewanDisukaiNotification($hewan, $request->user()));

            return back()->with('success', $hewan->nama.' ditambahkan ke hewan yang kamu sukai.');
        }

        return back()->with('success', $hewan->nama.' sudah ada di daftar hewan yang kamu sukai.');
    }

    public function destroy(Request $request, Hewan $hewan): RedirectResponse
    {
        $hewan->likes()->detach($request->user()->id);

        return back()->with('success', $hewan->nama.' dihapus dari hewan yang kamu sukai.');
    }
}
