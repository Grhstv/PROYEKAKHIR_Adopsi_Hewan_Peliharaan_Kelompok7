<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HewanRequest;
use App\Models\ActivityLog;
use App\Models\Hewan;
use App\Models\HewanFoto;
use App\Models\HewanMutation;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HewanController extends Controller
{
    public function index(Request $request)
    {
        $isModerationQueue = $request->input('moderasi') === 'pending_review';
        $hewans = Hewan::with(['kategori', 'rescuer'])
            ->cari($request->input('cari'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->when($isModerationQueue, fn ($q) => $q
                ->whereNotNull('rescuer_id')
                ->where('moderation_status', 'pending_review'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.hewan.index', [
            'hewans' => $hewans,
            'kategoris' => Kategori::orderBy('nama')->get(),
            'isModerationQueue' => $isModerationQueue,
        ]);
    }

    public function create()
    {
        return view('admin.hewan.create', [
            'hewan' => new Hewan(['status' => Hewan::TERSEDIA, 'jenis_kelamin' => 'jantan']),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(HewanRequest $request)
    {
        $data = $request->dataHewan();
        $data['status'] ??= Hewan::TERSEDIA;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        $hewan = Hewan::create($data);
        HewanMutation::create([
            'hewan_id' => $hewan->id,
            'nama_hewan' => $hewan->nama,
            'jenis' => HewanMutation::DITAMBAHKAN,
            'user_id' => $request->user()->id,
            'keterangan' => 'Hewan ditambahkan ke daftar shelter.',
        ]);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan ditambahkan.');
    }

    public function edit(Hewan $hewan)
    {
        return view('admin.hewan.edit', [
            'hewan' => $hewan,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(HewanRequest $request, Hewan $hewan)
    {
        $data = $request->dataHewan();

        if ($request->hasFile('foto')) {
            if ($hewan->foto) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        $hewan->update($data);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        if ($hewan->adopsis()->exists()) {
            return back()->with('error', 'Hewan ini memiliki riwayat pengajuan adopsi sehingga tidak dapat dihapus.');
        }

        if ($hewan->foto) {
            Storage::disk('public')->delete($hewan->foto);
        }
        HewanMutation::create([
            'hewan_id' => null,
            'nama_hewan' => $hewan->nama,
            'jenis' => HewanMutation::DIHAPUS,
            'user_id' => request()->user()->id,
            'keterangan' => 'Data hewan dihapus dari daftar shelter.',
        ]);
        $hewan->delete();

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan dihapus.');
    }

    public function moderate(Request $request, Hewan $hewan): RedirectResponse
    {
        abort_unless($hewan->rescuer_id !== null, 404);
        abort_unless($hewan->moderation_status === 'pending_review', 409, 'Pengajuan hewan ini sudah ditinjau.');

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'moderation_reason' => ['required_if:decision,rejected', 'nullable', 'string', 'max:500'],
        ]);

        $hewan->update([
            'moderation_status' => $data['decision'],
            'moderation_reason' => $data['decision'] === 'rejected' ? $data['moderation_reason'] : null,
        ]);

        return back()->with('success', 'Moderasi profil hewan berhasil disimpan.');
    }

    public function storeGallery(Request $request, Hewan $hewan): RedirectResponse
    {
        $data = $request->validate([
            'galeri' => ['required', 'array', 'min:1', 'max:10'],
            'galeri.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $urutan = (int) ($hewan->fotos()->max('urutan') ?? 0);

        foreach ($data['galeri'] as $foto) {
            $hewan->fotos()->create([
                'path' => $foto->store('hewan/galeri', 'public'),
                'urutan' => ++$urutan,
            ]);
        }

        ActivityLog::catat('hewan.galeri', 'Menambahkan foto galeri untuk '.$hewan->nama.'.', $hewan);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGallery(Request $request, Hewan $hewan, HewanFoto $foto): RedirectResponse
    {
        abort_unless($foto->hewan_id === $hewan->id, 404);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        ActivityLog::catat('hewan.galeri', 'Menghapus foto galeri untuk '.$hewan->nama.'.', $hewan);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
