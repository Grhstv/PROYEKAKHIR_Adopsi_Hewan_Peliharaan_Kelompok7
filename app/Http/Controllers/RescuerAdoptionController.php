<?php

namespace App\Http\Controllers;

use App\Models\Adopsi;
use App\Models\Conversation;
use App\Models\Hewan;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RescuerAdoptionController extends Controller
{
    public function index(Request $request): View
    {
        $adopsis = Adopsi::with(['user', 'hewan'])
            ->whereHas('hewan', fn ($query) => $query->where('rescuer_id', $request->user()->id))
            ->latest()
            ->paginate(15);

        return view('rescuer.adoptions', compact('adopsis'));
    }

    public function approve(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $adopsi, $data) {
            $application = Adopsi::query()->lockForUpdate()->findOrFail($adopsi->id);
            $hewan = Hewan::query()->lockForUpdate()->findOrFail($application->hewan_id);
            abort_unless($hewan->rescuer_id === $request->user()->id, 403);
            abort_unless($application->status === Adopsi::MENUNGGU, 409);
            abort_unless($hewan->status === Hewan::DALAM_PROSES_SELEKSI, 409);

            $application->update([
                'status' => Adopsi::DISETUJUI,
                'adoption_fee' => $hewan->adoption_fee,
                'fee_status' => $hewan->adoption_fee > 0 ? 'pending' : 'not_required',
                'catatan_admin' => $data['catatan'] ?? null,
                'diproses_at' => now(),
            ]);
            $this->sendStatusMessage($application, 'Pengajuan disetujui oleh Rescuer.');
        });

        return back()->with('success', 'Pengajuan disetujui. Adopter dapat melanjutkan proses penerimaan.');
    }

    public function reject(Request $request, Adopsi $adopsi): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $adopsi, $data) {
            $application = Adopsi::query()->lockForUpdate()->findOrFail($adopsi->id);
            $hewan = Hewan::query()->lockForUpdate()->findOrFail($application->hewan_id);
            abort_unless($hewan->rescuer_id === $request->user()->id, 403);
            abort_unless($application->status === Adopsi::MENUNGGU, 409);

            $application->update([
                'status' => Adopsi::DITOLAK,
                'catatan_admin' => $data['catatan'],
                'diproses_at' => now(),
            ]);

            if (! $hewan->adopsis()->whereIn('status', [Adopsi::MENUNGGU, Adopsi::DISETUJUI])->exists()) {
                $hewan->update(['status' => Hewan::TERSEDIA]);
            }
            $this->sendStatusMessage($application, 'Pengajuan ditolak oleh Rescuer.');
        });

        return back()->with('success', 'Pengajuan ditolak dan alasan disimpan.');
    }

    private function sendStatusMessage(Adopsi $adopsi, string $body): void
    {
        $conversation = Conversation::query()
            ->where('adopter_id', $adopsi->user_id)
            ->where('hewan_id', $adopsi->hewan_id)
            ->first();

        $conversation?->messages()->create([
            'sender_id' => null,
            'type' => Message::ADOPTION_CARD,
            'body' => $body,
            'metadata' => ['adopsi_id' => $adopsi->id, 'status' => $adopsi->status],
        ]);
        $conversation?->update(['last_message_at' => now()]);
    }
}
