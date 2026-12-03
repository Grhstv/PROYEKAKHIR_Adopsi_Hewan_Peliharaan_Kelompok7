<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PengajuanPenjual;
use App\Notifications\StatusPengajuanPenjualNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengajuanPenjualController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $cari = trim($request->string('cari')->toString());

        $applications = PengajuanPenjual::with(['user.adopterProfile', 'pemroses'])
            ->when(
                in_array($status, [PengajuanPenjual::MENUNGGU, PengajuanPenjual::DISETUJUI, PengajuanPenjual::DITOLAK], true),
                fn ($query) => $query->where('status', $status)
            )
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->whereHas('user', function ($userQuery) use ($cari): void {
                    $pattern = '%'.mb_strtolower($cari).'%';
                    $userQuery->whereRaw('LOWER(name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$pattern]);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengajuan-penjual.index', compact('applications', 'status', 'cari'));
    }

    public function show(PengajuanPenjual $pengajuanPenjual): View
    {
        return view('admin.pengajuan-penjual.show', [
            'application' => $pengajuanPenjual->load(['user.adopterProfile', 'pemroses']),
        ]);
    }

    public function setujui(Request $request, PengajuanPenjual $pengajuanPenjual): RedirectResponse
    {
        $data = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $application = DB::transaction(function () use ($request, $pengajuanPenjual, $data): ?PengajuanPenjual {
            $application = PengajuanPenjual::whereKey($pengajuanPenjual->id)->lockForUpdate()->firstOrFail();
            if ($application->status !== PengajuanPenjual::MENUNGGU) {
                return null;
            }

            $application->update([
                'status' => PengajuanPenjual::DISETUJUI,
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'diproses_oleh' => $request->user()->id,
                'diproses_at' => now(),
            ]);
            $application->user->assignRole('penjual');

            return $application->load('user');
        });

        if (! $application) {
            return back()->with('error', 'Permohonan ini sudah diproses.');
        }

        ActivityLog::catat('penjual.disetujui', $request->user()->name.' menyetujui permohonan penjual '.$application->user->name.'.', $application);
        Notifikasi::kirim($application->user, new StatusPengajuanPenjualNotification($application));

        return back()->with('success', 'Permohonan disetujui. Akun kini memiliki akses untuk memasang dan mengelola iklan hewan.');
    }

    public function tolak(Request $request, PengajuanPenjual $pengajuanPenjual): RedirectResponse
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:20', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Jelaskan alasan penolakan agar pemohon dapat memperbaiki permohonan.',
            'catatan_admin.min' => 'Catatan penolakan minimal 20 karakter.',
        ]);

        $application = DB::transaction(function () use ($request, $pengajuanPenjual, $data): ?PengajuanPenjual {
            $application = PengajuanPenjual::whereKey($pengajuanPenjual->id)->lockForUpdate()->firstOrFail();
            if ($application->status !== PengajuanPenjual::MENUNGGU) {
                return null;
            }

            $application->update([
                'status' => PengajuanPenjual::DITOLAK,
                'catatan_admin' => $data['catatan_admin'],
                'diproses_oleh' => $request->user()->id,
                'diproses_at' => now(),
            ]);

            return $application->load('user');
        });

        if (! $application) {
            return back()->with('error', 'Permohonan ini sudah diproses.');
        }

        ActivityLog::catat('penjual.ditolak', $request->user()->name.' menolak permohonan penjual '.$application->user->name.'.', $application);
        Notifikasi::kirim($application->user, new StatusPengajuanPenjualNotification($application));

        return back()->with('success', 'Permohonan ditolak dan alasan telah dikirim kepada pemohon.');
    }
}
