<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Notifications\StatusPengajuanNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengajuanAdopsiController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');

        $adopsis = Adopsi::with(['user', 'hewan.kategori'])
            ->where('pemilik_id', $request->user()->id)
            ->when(
                in_array($status, [Adopsi::MENUNGGU, Adopsi::DISETUJUI, Adopsi::DITOLAK], true),
                fn ($query) => $query->where('status', $status),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('adopter.pengajuan.index', compact('adopsis', 'status'));
    }

    public function show(Request $request, Adopsi $adopsi): View
    {
        $this->authorizePemilik($request, $adopsi);

        return view('adopter.pengajuan.show', [
            'adopsi' => $adopsi->load(['user', 'hewan.kategori', 'pemilik']),
        ]);
    }

    public function setujui(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);

        return $this->proses($request, $adopsi, Adopsi::DISETUJUI, $data['catatan'] ?? null);
    }

    public function tolak(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        return $this->proses($request, $adopsi, Adopsi::DITOLAK, $data['catatan']);
    }

    private function proses(Request $request, Adopsi $adopsi, string $status, ?string $catatan): RedirectResponse
    {
        $this->authorizePemilik($request, $adopsi);
        $ditolakOtomatis = collect();

        $galat = DB::transaction(function () use ($request, $adopsi, $status, $catatan, &$ditolakOtomatis): ?string {
            $hewan = Hewan::whereKey($adopsi->hewan_id)->lockForUpdate()->firstOrFail();
            $pengajuan = Adopsi::whereKey($adopsi->id)->lockForUpdate()->firstOrFail();

            abort_unless(
                (int) $pengajuan->pemilik_id === $request->user()->id
                    && (int) $hewan->pemilik_id === $request->user()->id,
                404,
            );

            if ($pengajuan->status !== Adopsi::MENUNGGU) {
                return 'Pengajuan ini sudah diproses.';
            }

            if ($status === Adopsi::DISETUJUI && $hewan->status !== Hewan::DALAM_PROSES_SELEKSI) {
                return 'Hewan ini sudah tidak tersedia untuk diproses.';
            }

            $pengajuan->update([
                'status' => $status,
                'catatan_admin' => $catatan,
                'diproses_at' => now(),
                'diproses_oleh' => $request->user()->id,
            ]);

            if ($status === Adopsi::DISETUJUI) {
                $hewan->update(['status' => Hewan::TERADOPSI]);
                HewanMutation::create([
                    'hewan_id' => $hewan->id,
                    'nama_hewan' => $hewan->nama,
                    'jenis' => HewanMutation::TERADOPSI,
                    'user_id' => $request->user()->id,
                    'keterangan' => 'Pemilik menerima pengajuan '.$pengajuan->nomor.' dari '.$pengajuan->user->name.'.',
                ]);

                foreach (AdopsiEvaluasi::JADWAL_HARI as $i => $hari) {
                    AdopsiEvaluasi::create([
                        'adopsi_id' => $pengajuan->id,
                        'urutan' => $i + 1,
                        'jadwal_at' => now()->addDays($hari)->toDateString(),
                        'status' => AdopsiEvaluasi::DIJADWALKAN,
                    ]);
                }

                $ditolakOtomatis = Adopsi::with(['user', 'hewan'])
                    ->where('hewan_id', $hewan->id)
                    ->where('id', '!=', $pengajuan->id)
                    ->where('status', Adopsi::MENUNGGU)
                    ->get();

                foreach ($ditolakOtomatis as $pengajuanLain) {
                    $pengajuanLain->update([
                        'status' => Adopsi::DITOLAK,
                        'catatan_admin' => 'Pemilik menerima pengajuan dari pemohon lain.',
                        'diproses_at' => now(),
                        'diproses_oleh' => $request->user()->id,
                    ]);
                }
            } elseif (! $hewan->adopsis()
                ->whereIn('status', [Adopsi::MENUNGGU, Adopsi::DISETUJUI])
                ->exists()) {
                $hewan->update(['status' => Hewan::TERSEDIA]);
            }

            return null;
        });

        if ($galat !== null) {
            return back()->with('error', $galat);
        }

        $adopsi->refresh()->load(['user', 'hewan']);
        $aksi = $status === Adopsi::DISETUJUI ? 'menerima' : 'menolak';
        ActivityLog::catat('pengajuan.status', 'Pemilik '.$aksi.' pengajuan '.$adopsi->nomor.'.', $adopsi);
        Notifikasi::kirim($adopsi->user, new StatusPengajuanNotification($adopsi));

        foreach ($ditolakOtomatis as $pengajuanLain) {
            $pengajuanLain->loadMissing(['user', 'hewan']);
            ActivityLog::catat('pengajuan.status', 'Pengajuan '.$pengajuanLain->nomor.' ditolak karena hewan diterima pemohon lain.', $pengajuanLain);
            Notifikasi::kirim($pengajuanLain->user, new StatusPengajuanNotification($pengajuanLain));
        }

        return back()->with('success', $status === Adopsi::DISETUJUI
            ? 'Pengajuan diterima. Hubungi calon adopter melalui WhatsApp untuk proses selanjutnya.'
            : 'Pengajuan ditolak.');
    }

    private function authorizePemilik(Request $request, Adopsi $adopsi): void
    {
        abort_unless((int) $adopsi->pemilik_id === $request->user()->id, 404);
    }
}
