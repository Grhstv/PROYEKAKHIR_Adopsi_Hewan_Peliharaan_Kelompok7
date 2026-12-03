<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use App\Models\AdoptionFeeDispute;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdoptionFeeDisputeController extends Controller
{
    public function index(): View
    {
        $disputes = AdoptionFeeDispute::with(['adopsi.hewan', 'opener', 'reviewer'])
            ->latest()
            ->paginate(15);

        return view('admin.adoption-disputes.index', compact('disputes'));
    }

    public function review(Request $request, AdoptionFeeDispute $dispute): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['release', 'refund', 'reject'])],
            'resolution' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $dispute, $data) {
            $lockedDispute = AdoptionFeeDispute::query()->lockForUpdate()->findOrFail($dispute->id);
            abort_unless($lockedDispute->status === 'pending', 409, 'Sengketa ini sudah ditangani.');

            $adopsi = Adopsi::query()->lockForUpdate()->findOrFail($lockedDispute->adopsi_id);
            if (in_array($data['decision'], ['release', 'refund'], true)) {
                abort_unless($adopsi->fee_status === 'paid', 409, 'Biaya belum berstatus terverifikasi.');
            }
            if ($data['decision'] === 'release') {
                abort_unless($adopsi->received_at !== null, 409, 'Biaya hanya dapat dilepas setelah penerimaan dikonfirmasi.');
                $adopsi->update(['fee_status' => 'released']);
            } elseif ($data['decision'] === 'refund') {
                $adopsi->update(['fee_status' => 'refunded']);
            }

            $lockedDispute->update([
                'status' => $data['decision'] === 'reject' ? 'rejected' : 'resolved',
                'decision' => $data['decision'],
                'resolution' => $data['resolution'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', 'Penanganan sengketa biaya berhasil disimpan.');
    }
}
