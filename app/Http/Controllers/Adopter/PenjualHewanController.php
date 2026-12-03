<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenjualHewanRequest;
use App\Models\ActivityLog;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PenjualHewanController extends Controller
{
    public function index(Request $request): View
    {
        $hewans = $request->user()->hewans()
            ->with('kategori')
            ->withCount('adopsis')
            ->latest()
            ->paginate(12);

        return view('penjual.hewan.index', compact('hewans'));
    }

    public function create(): View
    {
        return view('penjual.hewan.form', [
            'hewan' => new Hewan(['status' => Hewan::TERSEDIA, 'jenis_kelamin' => 'jantan']),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(PenjualHewanRequest $request): RedirectResponse
    {
        $data = $request->dataHewan();
        $data['foto'] = $request->file('foto')->store('hewan/penjual', 'public');
        $data['status'] = Hewan::TERSEDIA;

        if (blank($data['kontak_wa'] ?? null)) {
            $data['kontak_wa'] = $request->user()->adopterProfile?->no_telepon;
        }

        $hewan = $request->user()->hewans()->create($data);
        HewanMutation::create([
            'hewan_id' => $hewan->id,
            'nama_hewan' => $hewan->nama,
            'jenis' => HewanMutation::DITAMBAHKAN,
            'user_id' => $request->user()->id,
            'keterangan' => 'Penjual memasang iklan hewan.',
        ]);
        ActivityLog::catat('penjual.iklan.baru', $request->user()->name.' memasang iklan '.$hewan->nama.'.', $hewan);

        return redirect()->route('penjual.hewan.index')->with('success', 'Iklan berhasil dipasang dan tampil di katalog.');
    }

    public function edit(Request $request, Hewan $hewan): View|RedirectResponse
    {
        $this->pastikanPemilik($request, $hewan);

        if ($error = $this->pesanJikaTidakDapatDiubah($hewan)) {
            return redirect()->route('penjual.hewan.index')->with('error', $error);
        }

        return view('penjual.hewan.form', [
            'hewan' => $hewan->load('kategori'),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(PenjualHewanRequest $request, Hewan $hewan): RedirectResponse
    {
        $this->pastikanPemilik($request, $hewan);

        if ($error = $this->pesanJikaTidakDapatDiubah($hewan)) {
            return redirect()->route('penjual.hewan.index')->with('error', $error);
        }

        $data = $request->dataHewan();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan/penjual', 'public');
        }

        if (blank($data['kontak_wa'] ?? null)) {
            $data['kontak_wa'] = $request->user()->adopterProfile?->no_telepon;
        }

        $fotoLama = $hewan->foto;
        $hewan->update($data);
        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        ActivityLog::catat('penjual.iklan.ubah', $request->user()->name.' memperbarui iklan '.$hewan->nama.'.', $hewan);

        return redirect()->route('penjual.hewan.index')->with('success', 'Iklan berhasil diperbarui.');
    }

    public function destroy(Request $request, Hewan $hewan): RedirectResponse
    {
        $this->pastikanPemilik($request, $hewan);

        if ($hewan->adopsis()->exists()) {
            return back()->with('error', 'Iklan yang memiliki riwayat pengajuan tidak dapat dihapus. Ubah status melalui proses pengajuan.');
        }

        if ($hewan->foto) {
            Storage::disk('public')->delete($hewan->foto);
        }

        $nama = $hewan->nama;
        $hewan->delete();
        ActivityLog::catat('penjual.iklan.hapus', $request->user()->name.' menghapus iklan '.$nama.'.');

        return redirect()->route('penjual.hewan.index')->with('success', 'Iklan berhasil dihapus.');
    }

    private function pastikanPemilik(Request $request, Hewan $hewan): void
    {
        abort_unless((int) $hewan->pemilik_id === (int) $request->user()->id, 404);
    }

    private function pesanJikaTidakDapatDiubah(Hewan $hewan): ?string
    {
        if ($hewan->status !== Hewan::TERSEDIA) {
            return 'Iklan yang sudah ditandai teradopsi tidak dapat diubah.';
        }

        if ($hewan->adopsis()->where('status', 'menunggu')->exists()) {
            return 'Iklan tidak dapat diubah saat ada pengajuan pembeli yang sedang menunggu.';
        }

        return null;
    }
}
