<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdopsiRequest;
use App\Models\Adopsi;
use App\Models\AdoptionFeeDispute;
use App\Models\AmbassadorProfile;
use App\Models\Conversation;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\Message;
use App\Models\TermsAndCondition;
use App\Notifications\PengajuanBaruNotification;
use App\Services\Notifikasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/** Fitur untuk adopter: ajukan, lihat riwayat, batalkan pengajuan milik sendiri. */
class AdopsiController extends Controller
{
    public function create(Request $request, Hewan $hewan): View|RedirectResponse
    {
        abort_unless($hewan->isInAdoptionCatalog(), 404);
        abort_if($hewan->pemilik_id === $request->user()->id, 403);

        if ($hewan->status !== Hewan::TERSEDIA) {
            return redirect()->route('hewan.show', $hewan)->with('error', 'Hewan ini sudah tidak tersedia untuk diadopsi.');
        }

        if ($redirect = $this->profilBelumLengkap($request, $hewan)) {
            return $redirect;
        }

        $sudah = Adopsi::where('user_id', $request->user()->id)
            ->where('hewan_id', $hewan->id)->where('status', Adopsi::MENUNGGU)->exists();
        if ($sudah) {
            return redirect()->route('adopsi.index')->with('error', 'Anda sudah mengajukan adopsi untuk hewan ini.');
        }

        $referralCode = AmbassadorProfile::query()
            ->where('referral_code', $request->query('ref'))
            ->where('status', 'approved')
            ->where('user_id', '!=', $request->user()->id)
            ->value('referral_code');

        return view('adopsi.create', [
            'hewan' => $hewan,
            'referralCode' => $referralCode,
            'terms' => TermsAndCondition::aktif(),
        ]);
    }

    public function store(AdopsiRequest $request, Hewan $hewan): RedirectResponse
    {
        abort_unless($hewan->isInAdoptionCatalog(), 404);
        abort_if($hewan->pemilik_id === $request->user()->id, 403);

        if ($redirect = $this->profilBelumLengkap($request, $hewan)) {
            return $redirect;
        }

        $user = $request->user();
        $profile = $user->adopterProfile;
        $data = $request->safe()->except(['setuju', 'setuju_syarat']);
        $terms = TermsAndCondition::aktif();
        $referralCode = AmbassadorProfile::query()
            ->where('referral_code', $request->input('referral_code'))
            ->where('status', 'approved')
            ->where('user_id', '!=', $user->id)
            ->value('referral_code');

        $hasil = DB::transaction(function () use ($user, $profile, $hewan, $data, $referralCode, $terms) {
            $h = Hewan::whereKey($hewan->id)->lockForUpdate()->firstOrFail();
            abort_unless($h->isInAdoptionCatalog(), 404);

            if ($h->status !== Hewan::TERSEDIA) {
                return 'Hewan ini sudah tidak tersedia untuk diadopsi.';
            }

            $menunggu = Adopsi::where('user_id', $user->id)->where('status', Adopsi::MENUNGGU);

            if ((clone $menunggu)->where('hewan_id', $h->id)->exists()) {
                return 'Anda sudah mengajukan adopsi untuk hewan ini dan masih menunggu keputusan.';
            }
            if ((clone $menunggu)->count() >= 3) {
                return 'Maksimal 3 pengajuan yang boleh menunggu keputusan sekaligus.';
            }

            $adopsi = Adopsi::create($data + [
                'user_id' => $user->id,
                'hewan_id' => $h->id,
                'nama_lengkap' => $profile?->nama_lengkap ?: $user->name,
                'pemilik_id' => $h->pemilik_id,
                'alamat' => $profile?->alamat,
                'jumlah_anggota_keluarga' => $profile?->jumlah_anggota_keluarga,
                'persetujuan_keluarga' => $profile?->persetujuan_keluarga,
                'jumlah_hewan_dipelihara' => $profile?->jumlah_hewan_dipelihara,
                'kesiapan_kebutuhan' => $profile?->kesiapan_kebutuhan,
                'status' => Adopsi::MENUNGGU,
                'adoption_fee' => $h->adoption_fee,
                'fee_status' => $h->adoption_fee > 0 ? 'pending' : 'not_required',
                'referral_code' => $referralCode,
                'terms_version' => $terms['version'],
                'terms_accepted' => true,
                'terms_accepted_at' => now(),
                'terms_snapshot' => $terms['content'],
            ]);
            $h->update(['status' => Hewan::DALAM_PROSES_SELEKSI]);

            if ($h->rescuer_id) {
                $conversation = Conversation::firstOrCreate([
                    'adopter_id' => $user->id,
                    'rescuer_id' => $h->rescuer_id,
                    'hewan_id' => $h->id,
                    'is_admin_support' => false,
                ]);
                $conversation->messages()->create([
                    'sender_id' => null,
                    'type' => Message::ADOPTION_CARD,
                    'body' => 'Formulir skrining adopsi telah dikirim.',
                    'metadata' => ['adopsi_id' => $adopsi->id, 'status' => $adopsi->status],
                ]);
                $conversation->update(['last_message_at' => now()]);
            }

            return $adopsi;
        });

        if (is_string($hasil)) {
            return back()->withInput()->with('error', $hasil);
        }

        $hasil->load(['user', 'hewan', 'pemilik']);
        $penerima = Notifikasi::staf();
        if ($hasil->pemilik) {
            $penerima->push($hasil->pemilik);
        }

        Notifikasi::kirim($penerima->unique('id'), new PengajuanBaruNotification($hasil));

        return redirect()->route('adopsi.index')->with('success', 'Pengajuan adopsi terkirim. Tunggu tinjauan Rescuer/Shelter.');
    }

    private function profilBelumLengkap(Request $request, Hewan $hewan): ?RedirectResponse
    {
        $user = $request->user();
        if ($user->hasRole('admin') || $user->adopterProfile?->isComplete()) {
            return null;
        }

        session(['url.profil_kembali' => route('adopsi.create', $hewan)]);

        return redirect()->route('adopter.profile.edit')
            ->with('error', 'Lengkapi profil adopter terlebih dahulu sebelum mengajukan adopsi.');
    }

    /** Riwayat milik sendiri: query selalu dibatasi user yang login. */
    public function index(Request $request): View
    {
        $adopsis = $request->user()->adopsis()
            ->with(['hewan.kategori', 'feeDispute'])
            ->latest()
            ->paginate(10);

        return view('adopsi.index', compact('adopsis'));
    }

    public function destroy(Request $request, Adopsi $adopsi): RedirectResponse
    {
        Gate::authorize('cancel', $adopsi); // 403 jika bukan pemilik atau status bukan menunggu

        $adopsi->update(['status' => Adopsi::DIBATALKAN, 'diproses_at' => now()]);
        $adopsi->hewan()->where('status', Hewan::DALAM_PROSES_SELEKSI)->update(['status' => Hewan::TERSEDIA]);

        return back()->with('success', 'Pengajuan dibatalkan.');
    }

    public function confirmReceipt(Request $request, Adopsi $adopsi): RedirectResponse
    {
        Gate::authorize('confirmReceipt', $adopsi);

        if ($adopsi->adoption_fee > 0 && $adopsi->fee_status !== 'paid') {
            return back()->with('error', 'Konfirmasi penerimaan tersedia setelah pembayaran biaya pengganti terverifikasi.');
        }

        DB::transaction(function () use ($adopsi, $request) {
            $lockedAdopsi = Adopsi::query()->lockForUpdate()->findOrFail($adopsi->id);
            $hewan = Hewan::query()->lockForUpdate()->findOrFail($lockedAdopsi->hewan_id);
            abort_unless($lockedAdopsi->status === Adopsi::DISETUJUI && $lockedAdopsi->received_at === null, 409);

            $lockedAdopsi->update(['received_at' => now()]);
            $hewan->update(['status' => Hewan::TERADOPSI]);
            Conversation::query()->where('adopter_id', $lockedAdopsi->user_id)
                ->where('hewan_id', $hewan->id)
                ->first()?->messages()->create([
                    'sender_id' => null,
                    'type' => Message::ADOPTION_CARD,
                    'body' => 'Penerimaan hewan telah dikonfirmasi.',
                    'metadata' => ['adopsi_id' => $lockedAdopsi->id, 'status' => $lockedAdopsi->status, 'received' => true],
                ]);
            if ($lockedAdopsi->referral_code) {
                AmbassadorProfile::query()
                    ->where('referral_code', $lockedAdopsi->referral_code)
                    ->where('status', 'approved')
                    ->increment('reward_points');
            }
            HewanMutation::create([
                'hewan_id' => $hewan->id,
                'nama_hewan' => $hewan->nama,
                'jenis' => HewanMutation::TERADOPSI,
                'user_id' => $request->user()->id,
                'keterangan' => 'Penerimaan hewan dikonfirmasi oleh adopter.',
            ]);
        });

        return back()->with('success', 'Penerimaan hewan berhasil dikonfirmasi.');
    }

    public function openFeeDispute(Request $request, Adopsi $adopsi): RedirectResponse
    {
        Gate::authorize('openFeeDispute', $adopsi);
        $data = $request->validate(['reason' => ['required', 'string', 'min:20', 'max:3000']]);

        $dispute = AdoptionFeeDispute::create([
            'adopsi_id' => $adopsi->id,
            'opened_by' => $request->user()->id,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        $conversation = Conversation::query()
            ->where('adopter_id', $adopsi->user_id)
            ->where('hewan_id', $adopsi->hewan_id)
            ->first();
        $conversation?->messages()->create([
            'sender_id' => null,
            'type' => Message::ADOPTION_CARD,
            'body' => 'Sengketa biaya pengganti telah dikirim kepada Admin PetHaven.',
            'metadata' => ['adopsi_id' => $adopsi->id, 'dispute_id' => $dispute->id, 'status' => 'disputed'],
        ]);
        $conversation?->update(['last_message_at' => now()]);

        return back()->with('success', 'Sengketa biaya dikirim kepada Admin untuk ditinjau.');
    }
}
