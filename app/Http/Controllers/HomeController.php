<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        return view('welcome', [
            'terbaru' => Hewan::denganInfoMarketplace($request->user()?->id)
                ->with('kategori')->tersedia()->latest()->take(6)->get(),
            'totalTersedia' => Hewan::tersedia()->count(),
            'totalTeradopsi' => Hewan::where('status', Hewan::TERADOPSI)->count(),
            'kategoris' => Kategori::withCount(['hewans' => fn ($q) => $q->where('status', Hewan::TERSEDIA)])
                ->orderBy('nama')->get(),
        ]);
    }
}
