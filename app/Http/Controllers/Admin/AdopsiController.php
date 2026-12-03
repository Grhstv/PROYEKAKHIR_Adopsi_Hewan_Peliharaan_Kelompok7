<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Notifications\CatatanPengajuanNotification;
use App\Notifications\StatusPengajuanNotification;
use App\Services\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdopsiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', Adopsi::MENUNGGU);
        $cari = trim((string) $request->input('cari'));

        $adopsis = Adopsi::with(['user.adopterProfile', 'hewan.kategori', 'pemroses'])
            ->whereNull('pemilik_id')
            ->when(in_array($status, [Adopsi::MENUNGGU, Adopsi::DISETUJUI, Adopsi::DITOLAK, Adopsi::DIBATALKAN], true),
                fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(function ($w) use ($pola) {
                    $w->whereHas('user', fn ($u) => $u->whereRaw('LOWER(name) LIKE ?', [$pola]))
                        ->orWhereHas('hewan', fn ($h) => $h->whereRaw('LOWER(nama) LIKE ?', [$pola]));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.adopsi.index', compact('adopsis', 'status', 'cari'));
    }

    public function setujui(Request $request, Adopsi $adopsi)
    {
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);

        $galat = DB::transaction(function () use ($adopsi, $data, $request) {
            $a = Adopsi::whereKey($adopsi->id)->lockForUpdate()->firstOrFail();
            abort_unless($a->pemilik_id === null, 404);
            if ($a->status !== Adopsi::MENUNGGU) {
                return 'Pengajuan ini sudah diproses.';
            }

            $h = Hewan::whereKey($a->hewan_id)->lockForUpdate()->firstOrFail();
            if ($h->status !== Hewan::TERSEDIA) {
                return 'Hewan sudah tidak tersedia.';
            }

            $a->update([
                'status' => Adopsi::DISETUJUI,
                'catatan_admin' => $data['catatan'] ?? null,
                'diproses_at' => now(),
                'diproses_oleh' => $request->user()->id,
            ]);
            $h->update(['status' => Hewan::TERADOPSI]);
            HewanMutation::create([
                'hewan_id' => $h->id,
                'nama_hewan' => $h->nama,
                'jenis' => HewanMutation::TERADOPSI,
                'user_id' => $request->user()->id,
                'keterangan' => 'Hewan diadopsi oleh '.$a->user->name.'.',
            ]);

            // Jadwal evaluasi pascaadopsi.
            foreach (AdopsiEvaluasi::JADWAL_HARI as $i => $hari) {
                AdopsiEvaluasi::create([
                    'adopsi_id' => $a->id,
                    'urutan' => $i + 1,
                    'jadwal_at' => now()->addDays($hari)->toDateString(),
                    'status' => AdopsiEvaluasi::DIJADWALKAN,
                ]);
            }

            // Pengajuan lain untuk hewan yang sama otomatis ditolak.
            Adopsi::where('hewan_id', $h->id)
                ->where('id', '!=', $a->id)
                ->where('status', Adopsi::MENUNGGU)
                ->update([
                    'status' => Adopsi::DITOLAK,
                    'catatan_admin' => 'Hewan sudah diadopsi oleh pemohon lain.',
                    'diproses_at' => now(),
                    'diproses_oleh' => $request->user()->id,
                ]);

            return null;
        });

        if (! $galat) {
            $adopsi->refresh()->load(['user', 'hewan']);
            ActivityLog::catat('pengajuan.status', 'Menyetujui pengajuan '.$adopsi->nomor.' ('.$adopsi->hewan->nama.').', $adopsi);
            Notifikasi::kirim($adopsi->user, new StatusPengajuanNotification($adopsi));
        }

        return back()->with($galat ? 'error' : 'success', $galat ?? 'Pengajuan disetujui. Hewan ditandai teradopsi.');
    }

    public function tolak(Request $request, Adopsi $adopsi)
    {
        abort_unless($adopsi->pemilik_id === null, 404);

        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($adopsi->status !== Adopsi::MENUNGGU) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $adopsi->update([
            'status' => Adopsi::DITOLAK,
            'catatan_admin' => $data['catatan'],
            'diproses_at' => now(),
            'diproses_oleh' => $request->user()->id,
        ]);

        $adopsi->load(['user', 'hewan']);
        ActivityLog::catat('pengajuan.status', 'Menolak pengajuan '.$adopsi->nomor.' ('.$adopsi->hewan->nama.').', $adopsi);
        Notifikasi::kirim($adopsi->user, new StatusPengajuanNotification($adopsi));

        return back()->with('success', 'Pengajuan ditolak.');
    }

    /** Catatan untuk adopter pada pengajuan yang masih menunggu (tanpa mengubah status). */
    public function catatan(Request $request, Adopsi $adopsi)
    {
        abort_unless($adopsi->pemilik_id === null, 404);

        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']], [
            'catatan.required' => 'Isi catatan wajib diisi.',
        ]);

        if ($adopsi->status !== Adopsi::MENUNGGU) {
            return back()->with('error', 'Catatan hanya dapat diberikan pada pengajuan yang masih menunggu.');
        }

        $adopsi->update(['catatan_admin' => $data['catatan']]);
        $adopsi->load(['user', 'hewan']);
        ActivityLog::catat('pengajuan.catatan', 'Memberi catatan pada pengajuan '.$adopsi->nomor.'.', $adopsi);
        Notifikasi::kirim($adopsi->user, new CatatanPengajuanNotification($adopsi));

        return back()->with('success', 'Catatan dikirim ke adopter.');
    }
}
