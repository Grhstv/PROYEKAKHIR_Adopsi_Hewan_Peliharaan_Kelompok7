<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengajuanPenjualRequest;
use App\Models\ActivityLog;
use App\Models\PengajuanPenjual;
use App\Models\TermsAndCondition;
use App\Models\User;
use App\Notifications\PengajuanPenjualBaruNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengajuanPenjualController extends Controller
{
    private const SYARAT_PENJUAL = <<<'TEXT'
1. Pemohon berusia minimal 18 tahun dan telah melengkapi profil serta foto lingkungan tempat hewan dirawat.
2. Pemohon hanya menawarkan hewan yang dimiliki atau memiliki izin tertulis dari pemilik yang sah.
3. Informasi identitas, asal, kesehatan, harga, lokasi, dan seluruh foto hewan harus benar dan milik pemohon.
4. Pemohon bersedia menjaga kesejahteraan hewan, menanggapi calon adopter dengan sopan, dan tidak meminta pembayaran melalui PetHaven.
5. Admin dapat meminta klarifikasi, menolak permohonan, atau menonaktifkan akses penjual bila ditemukan pelanggaran.
TEXT;

    public function index(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasRole('penjual')) {
            return redirect()->route('penjual.hewan.index');
        }

        $application = $user->pengajuanPenjuals()->latest()->first();
        $terms = TermsAndCondition::aktif();

        return view('penjual.permohonan.index', [
            'application' => $application,
            'profile' => $user->adopterProfile,
            'profileReady' => $user->adopterProfile?->isComplete() && $user->adopterProfile?->foto_lingkungan,
            'minimumAgeMet' => $user->adopterProfile?->tanggal_lahir?->age >= 18,
            'terms' => $terms,
            'sellerTerms' => self::SYARAT_PENJUAL,
            'termsSnapshot' => $terms['content']."\n\nPersyaratan penjual:\n".self::SYARAT_PENJUAL,
        ]);
    }

    public function store(PengajuanPenjualRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->adopterProfile;

        if (! $profile?->isComplete() || ! $profile->foto_lingkungan) {
            session(['url.profil_kembali' => route('penjual.permohonan.index')]);

            return redirect()->route('adopter.profile.edit')
                ->with('error', 'Lengkapi profil adopter dan unggah foto lingkungan sebelum mengajukan status penjual.');
        }

        if (! $profile->tanggal_lahir || $profile->tanggal_lahir->age < 18) {
            return back()->withInput()->withErrors([
                'tanggal_lahir' => 'Pemohon penjual harus berusia minimal 18 tahun.',
            ]);
        }

        if ($user->hasRole('penjual')) {
            return redirect()->route('penjual.hewan.index')
                ->with('error', 'Akun ini sudah memiliki akses penjual.');
        }

        $terms = TermsAndCondition::aktif();
        $application = DB::transaction(function () use ($request, $user, $terms): ?PengajuanPenjual {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $latest = $user->pengajuanPenjuals()->latest()->first();
            if ($latest?->status === PengajuanPenjual::MENUNGGU) {
                return null;
            }

            return $user->pengajuanPenjuals()->create($request->safe()->except([
                'persetujuan_pemilik',
                'setuju_syarat',
            ]) + [
                'jenis_hewan' => 'Semua jenis hewan',
                'konfirmasi_pemilik' => true,
                'status' => PengajuanPenjual::MENUNGGU,
                'terms_version' => $terms['version'],
                'terms_accepted_at' => now(),
                'terms_snapshot' => $terms['content']."\n\nPersyaratan penjual:\n".self::SYARAT_PENJUAL,
            ]);
        });

        if (! $application) {
            return redirect()->route('penjual.permohonan.index')
                ->with('error', 'Permohonan penjual sebelumnya masih menunggu pemeriksaan admin.');
        }

        ActivityLog::catat('penjual.permohonan', $user->name.' mengajukan verifikasi sebagai penjual.', $application);
        Notifikasi::kirim(
            User::role('admin')->get(),
            new PengajuanPenjualBaruNotification($application->load('user'))
        );

        return redirect()->route('penjual.permohonan.index')
            ->with('success', 'Permohonan penjual terkirim dan menunggu pemeriksaan admin.');
    }
}
