<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use App\Notifications\StatusPengajuanNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdopsiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', Adopsi::MENUNGGU);

        $adopsis = Adopsi::with(['user', 'hewan.kategori'])
            ->whereNull('pemilik_id')
            ->whereHas('hewan', fn ($query) => $query->whereNull('pemilik_id'))
            ->when(in_array($status, [Adopsi::MENUNGGU, Adopsi::DISETUJUI, Adopsi::DITOLAK, Adopsi::DIBATALKAN], true),
                fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.adopsi.index', compact('adopsis', 'status'));
    }

    public function setujui(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        $adopsi->loadMissing('hewan');
        abort_unless($adopsi->pemilik_id === null && $adopsi->hewan->pemilik_id === null, 404);
        $ditolakOtomatis = collect();

        $galat = DB::transaction(function () use ($request, $adopsi, $data, &$ditolakOtomatis) {
            $a = Adopsi::whereKey($adopsi->id)->lockForUpdate()->firstOrFail();
            abort_unless($a->pemilik_id === null, 404);
            if ($a->status !== Adopsi::MENUNGGU) {
                return 'Pengajuan ini sudah diproses.';
            }

            $h = Hewan::whereKey($a->hewan_id)->lockForUpdate()->firstOrFail();
            abort_unless($h->pemilik_id === null, 404);
            if (! in_array($h->status, [Hewan::TERSEDIA, Hewan::DALAM_PROSES_SELEKSI], true)) {
                return 'Hewan tidak berada dalam proses seleksi.';
            }

            $a->update([
                'status' => Adopsi::DISETUJUI,
                'adoption_fee' => $h->adoption_fee,
                'fee_status' => $h->adoption_fee > 0 ? 'pending' : 'not_required',
                'catatan_admin' => $data['catatan'] ?? null,
                'diproses_at' => now(),
                'diproses_oleh' => $request->user()->id,
            ]);
            $h->update(['status' => Hewan::DALAM_PROSES_SELEKSI]);

            foreach (AdopsiEvaluasi::JADWAL_HARI as $i => $hari) {
                AdopsiEvaluasi::create([
                    'adopsi_id' => $a->id,
                    'urutan' => $i + 1,
                    'jadwal_at' => now()->addDays($hari)->toDateString(),
                    'status' => AdopsiEvaluasi::DIJADWALKAN,
                ]);
            }

            $ditolakOtomatis = Adopsi::with(['user', 'hewan'])
                ->where('hewan_id', $h->id)
                ->where('id', '!=', $a->id)
                ->where('status', Adopsi::MENUNGGU)
                ->get();

            foreach ($ditolakOtomatis as $pengajuanLain) {
                $pengajuanLain->update([
                    'status' => Adopsi::DITOLAK,
                    'catatan_admin' => 'Hewan sudah diproses untuk pemohon lain.',
                    'diproses_at' => now(),
                    'diproses_oleh' => $request->user()->id,
                ]);
            }

            return null;
        });

        if ($galat !== null) {
            return back()->with('error', $galat);
        }

        $adopsi->refresh()->load(['user', 'hewan']);
        ActivityLog::catat('pengajuan.status', 'Menyetujui pengajuan '.$adopsi->nomor.'.', $adopsi);
        Notifikasi::kirim($adopsi->user, new StatusPengajuanNotification($adopsi));

        foreach ($ditolakOtomatis as $pengajuanLain) {
            $pengajuanLain->loadMissing(['user', 'hewan']);
            ActivityLog::catat('pengajuan.status', 'Pengajuan '.$pengajuanLain->nomor.' ditolak karena hewan diproses untuk pemohon lain.', $pengajuanLain);
            Notifikasi::kirim($pengajuanLain->user, new StatusPengajuanNotification($pengajuanLain));
        }

        return back()->with('success', 'Pengajuan disetujui. Tunggu pembayaran (jika ada) dan konfirmasi penerimaan.');
    }

    public function tolak(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);
        $adopsi->loadMissing('hewan');
        abort_unless($adopsi->pemilik_id === null && $adopsi->hewan->pemilik_id === null, 404);

        if ($adopsi->status !== Adopsi::MENUNGGU) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $adopsi->update([
            'status' => Adopsi::DITOLAK,
            'catatan_admin' => $data['catatan'],
            'diproses_at' => now(),
            'diproses_oleh' => $request->user()->id,
        ]);
        if (! $adopsi->hewan->adopsis()
            ->whereIn('status', [Adopsi::MENUNGGU, Adopsi::DISETUJUI])
            ->where('id', '!=', $adopsi->id)
            ->exists()) {
            $adopsi->hewan()->where('status', Hewan::DALAM_PROSES_SELEKSI)->update(['status' => Hewan::TERSEDIA]);
        }

        $adopsi->refresh()->load(['user', 'hewan']);
        ActivityLog::catat('pengajuan.status', 'Menolak pengajuan '.$adopsi->nomor.'.', $adopsi);
        Notifikasi::kirim($adopsi->user, new StatusPengajuanNotification($adopsi));

        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function markFeePaid(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate([
            'payment_reference' => ['required', 'string', 'max:255'],
        ]);
        $adopsi->loadMissing('hewan');
        abort_unless($adopsi->pemilik_id === null && $adopsi->hewan->pemilik_id === null, 404);

        DB::transaction(function () use ($adopsi, $data) {
            $lockedAdopsi = Adopsi::query()->lockForUpdate()->findOrFail($adopsi->id);
            abort_unless(
                $lockedAdopsi->status === Adopsi::DISETUJUI
                    && $lockedAdopsi->adoption_fee > 0
                    && $lockedAdopsi->fee_status === 'pending',
                409,
                'Pengajuan ini tidak menunggu verifikasi pembayaran.'
            );

            $lockedAdopsi->update([
                'fee_status' => 'paid',
                'payment_reference' => $data['payment_reference'],
            ]);
        });

        return back()->with('success', 'Pembayaran biaya pengganti ditandai terverifikasi.');
    }
}
