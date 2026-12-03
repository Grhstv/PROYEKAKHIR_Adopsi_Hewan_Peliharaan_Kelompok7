<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdopsiRequest;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\TermsAndCondition;
use App\Notifications\PengajuanBaruNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdopsiController extends Controller
{
    private const MAKS_PENGAJUAN_MENUNGGU = 3;

    public function create(Request $request, Hewan $hewan): View|RedirectResponse
    {
        abort_if((int) $hewan->pemilik_id === $request->user()->id, 403);

        if ($hewan->status !== Hewan::TERSEDIA) {
            return redirect()->route('hewan.show', $hewan)
                ->with('error', 'Hewan ini sudah tidak tersedia untuk diajukan.');
        }

        $sudahMengajukan = Adopsi::where('user_id', $request->user()->id)
            ->where('hewan_id', $hewan->id)
            ->where('status', Adopsi::MENUNGGU)
            ->exists();

        if ($sudahMengajukan) {
            return redirect()->route('adopsi.index')
                ->with('error', 'Pengajuan untuk hewan ini masih menunggu persetujuan pemilik.');
        }

        return view('adopsi.create', [
            'hewan' => $hewan->load('kategori'),
            'profile' => $request->user()->adopterProfile,
            'terms' => TermsAndCondition::aktif(),
        ]);
    }

    public function store(AdopsiRequest $request, Hewan $hewan): RedirectResponse
    {
        $user = $request->user();
        abort_if((int) $hewan->pemilik_id === $user->id, 403);

        $terms = TermsAndCondition::aktif();
        $data = $request->safe()->except(['setuju', 'setuju_syarat']) + [
            'terms_accepted' => true,
            'terms_accepted_at' => now(),
            'terms_version' => $terms['version'],
            'terms_snapshot' => $terms['content'],
        ];

        $dibuat = null;
        $galat = DB::transaction(function () use ($user, $hewan, $data, &$dibuat): ?string {
            $listing = Hewan::whereKey($hewan->id)->lockForUpdate()->firstOrFail();

            if ($listing->status !== Hewan::TERSEDIA) {
                return 'Hewan ini sudah tidak tersedia untuk diajukan.';
            }

            if ((int) $listing->pemilik_id === $user->id) {
                return 'Anda tidak dapat mengajukan hewan milik sendiri.';
            }

            $menunggu = Adopsi::where('user_id', $user->id)->where('status', Adopsi::MENUNGGU);

            if ((clone $menunggu)->where('hewan_id', $listing->id)->exists()) {
                return 'Pengajuan untuk hewan ini masih menunggu persetujuan pemilik.';
            }

            if ((clone $menunggu)->count() >= self::MAKS_PENGAJUAN_MENUNGGU) {
                return 'Maksimal '.self::MAKS_PENGAJUAN_MENUNGGU.' pengajuan boleh menunggu sekaligus.';
            }

            $dibuat = Adopsi::create($data + [
                'user_id' => $user->id,
                'hewan_id' => $listing->id,
                'pemilik_id' => $listing->pemilik_id,
                'status' => Adopsi::MENUNGGU,
            ]);

            return null;
        });

        if ($galat !== null) {
            return back()->withInput()->with('error', $galat);
        }

        $dibuat->load(['user', 'hewan', 'pemilik']);
        ActivityLog::catat('pengajuan.baru', $user->name.' mengajukan '.$dibuat->hewan->nama.' ('.$dibuat->nomor.').', $dibuat);

        $penerima = $dibuat->pemilik ?? Notifikasi::admin();
        Notifikasi::kirim($penerima, new PengajuanBaruNotification($dibuat));

        return redirect()->route('adopsi.index')
            ->with('success', 'Pengajuan terkirim dan menunggu persetujuan pemilik hewan.');
    }

    public function index(Request $request): View
    {
        $adopsis = $request->user()->adopsis()
            ->with(['hewan.kategori', 'pemilik'])
            ->latest()
            ->paginate(10);

        return view('adopsi.index', compact('adopsis'));
    }

    public function destroy(Request $request, Adopsi $adopsi): RedirectResponse
    {
        Gate::authorize('cancel', $adopsi);

        $adopsi->update(['status' => Adopsi::DIBATALKAN, 'diproses_at' => now()]);
        ActivityLog::catat('pengajuan.status', $request->user()->name.' membatalkan pengajuan '.$adopsi->nomor.'.', $adopsi);

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
