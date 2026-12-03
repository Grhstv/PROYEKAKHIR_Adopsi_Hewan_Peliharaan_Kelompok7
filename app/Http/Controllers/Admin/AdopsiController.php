<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\Hewan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdopsiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', Adopsi::MENUNGGU);

        $adopsis = Adopsi::with(['user', 'hewan.kategori'])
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

        $galat = DB::transaction(function () use ($adopsi, $data) {
            $a = Adopsi::whereKey($adopsi->id)->lockForUpdate()->firstOrFail();
            if ($a->status !== Adopsi::MENUNGGU) {
                return 'Pengajuan ini sudah diproses.';
            }

            $h = Hewan::whereKey($a->hewan_id)->lockForUpdate()->firstOrFail();
            if (! in_array($h->status, [Hewan::TERSEDIA, Hewan::DALAM_PROSES_SELEKSI], true)) {
                return 'Hewan tidak berada dalam proses seleksi.';
            }

            $a->update([
                'status' => Adopsi::DISETUJUI,
                'adoption_fee' => $h->adoption_fee,
                'fee_status' => $h->adoption_fee > 0 ? 'pending' : 'not_required',
                'catatan_admin' => $data['catatan'] ?? null,
                'diproses_at' => now(),
            ]);
            $h->update(['status' => Hewan::DALAM_PROSES_SELEKSI]);

            // Pengajuan lain untuk hewan yang sama otomatis ditolak.
            Adopsi::where('hewan_id', $h->id)
                ->where('id', '!=', $a->id)
                ->where('status', Adopsi::MENUNGGU)
                ->update([
                    'status' => Adopsi::DITOLAK,
                    'catatan_admin' => 'Hewan sudah diadopsi oleh pemohon lain.',
                    'diproses_at' => now(),
                ]);

            return null;
        });

        return back()->with($galat ? 'error' : 'success', $galat ?? 'Pengajuan disetujui. Tunggu pembayaran (jika ada) dan konfirmasi penerimaan.');
    }

    public function tolak(Request $request, Adopsi $adopsi): RedirectResponse
    {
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
        ]);
        if (! $adopsi->hewan->adopsis()
            ->whereIn('status', [Adopsi::MENUNGGU, Adopsi::DISETUJUI])
            ->where('id', '!=', $adopsi->id)
            ->exists()) {
            $adopsi->hewan()->where('status', Hewan::DALAM_PROSES_SELEKSI)->update(['status' => Hewan::TERSEDIA]);
        }

        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function markFeePaid(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate([
            'payment_reference' => ['required', 'string', 'max:255'],
        ]);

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
