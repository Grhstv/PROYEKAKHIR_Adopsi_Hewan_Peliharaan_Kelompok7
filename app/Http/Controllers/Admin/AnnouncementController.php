<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('author')->latest()->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:10000'],
            'publish_now' => ['nullable', 'boolean'],
        ]);

        Announcement::create([
            'created_by' => $request->user()->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'published_at' => $request->boolean('publish_now') ? now() : null,
        ]);

        return back()->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function togglePublication(Announcement $announcement): RedirectResponse
    {
        $announcement->update([
            'published_at' => $announcement->published_at ? null : now(),
        ]);

        return back()->with('success', 'Status publikasi pengumuman diperbarui.');
    }
}
