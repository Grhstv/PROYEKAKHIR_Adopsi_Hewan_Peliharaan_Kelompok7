<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'terbaru' => Hewan::inAdoptionCatalog()->with('kategori')->where('moderation_status', 'approved')->tersedia()->latest()->take(6)->get(),
            'totalTersedia' => Hewan::inAdoptionCatalog()->where('moderation_status', 'approved')->tersedia()->count(),
            'totalTeradopsi' => Hewan::inAdoptionCatalog()->where('moderation_status', 'approved')->where('status', Hewan::TERADOPSI)->count(),
            'announcements' => Announcement::published()->latest('published_at')->limit(3)->get(),
            'kategoris' => Kategori::withCount(['hewans' => fn ($q) => $q->inAdoptionCatalog()->where('status', Hewan::TERSEDIA)->where('moderation_status', 'approved')])
                ->orderBy('nama')->get(),
        ]);
    }
}
