<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenitipanRequest;
use App\Models\ActivityLog;
use App\Models\Kategori;
use App\Models\PenitipanHewan;
use App\Notifications\PenitipanBaruNotification;
use App\Services\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Adopter menitipkan hewannya untuk diadopsi orang lain. Hewan baru tampil di katalog setelah petugas menyetujui. */
class PenitipanController extends Controller
{
    private const MAKS_MENUNGGU = 3;

    public function index(Request $request)
    {
        return view('penitipan.index', [
            'penitipans' => $request->user()->penitipans()->with('kategori')->latest()->paginate(10),
        ]);
    }

    public function create(Request $request)
    {
        if ($belum = $this->profilBelumLengkap($request)) {
            return $belum;
        }

        return view('penitipan.create', ['kategoris' => Kategori::orderBy('nama')->get()]);
    }

    public function store(PenitipanRequest $request)
    {
        $user = $request->user();

        if ($belum = $this->profilBelumLengkap($request)) {
            return $belum;
        }

        if ($user->penitipans()->where('status', PenitipanHewan::MENUNGGU)->count() >= self::MAKS_MENUNGGU) {
            return back()->withInput()->with('error', 'Maksimal '.self::MAKS_MENUNGGU.' penitipan yang boleh menunggu verifikasi sekaligus.');
        }

        $data = $request->safe()->except(['foto', 'setuju']);
        $data['foto'] = $request->file('foto')->store('hewan/titip', 'public');

        $penitipan = $user->penitipans()->create($data + ['status' => PenitipanHewan::MENUNGGU]);

        ActivityLog::catat('penitipan.baru', $user->name.' menitipkan hewan '.$penitipan->nama.'.', $penitipan);
        Notifikasi::kirim(Notifikasi::staf(), new PenitipanBaruNotification($penitipan->load('user')));

        return redirect()->route('penitipan.index')->with('success', 'Penitipan terkirim. Petugas akan memverifikasi sebelum hewan tampil di katalog.');
    }

    public function destroy(Request $request, PenitipanHewan $penitipan)
    {
        abort_unless($penitipan->user_id === $request->user()->id, 403);

        if ($penitipan->status !== PenitipanHewan::MENUNGGU) {
            return back()->with('error', 'Hanya penitipan yang masih menunggu yang dapat dibatalkan.');
        }

        if ($penitipan->foto) {
            Storage::disk('public')->delete($penitipan->foto);
        }
        $penitipan->update(['status' => PenitipanHewan::DIBATALKAN, 'foto' => null, 'diproses_at' => now()]);
        ActivityLog::catat('penitipan.status', $request->user()->name.' membatalkan penitipan '.$penitipan->nama.'.', $penitipan);

        return back()->with('success', 'Penitipan dibatalkan.');
    }

    /** Pemilik wajib punya profil lengkap agar petugas dapat menghubunginya. */
    private function profilBelumLengkap(Request $request)
    {
        $profile = $request->user()->adopterProfile;
        if ($profile && $profile->isComplete()) {
            return null;
        }

        session(['url.profil_kembali' => $request->fullUrl()]);

        return redirect()->route('adopter.profile.edit')
            ->with('error', 'Lengkapi profil terlebih dahulu sebelum menitipkan hewan.');
    }
}
