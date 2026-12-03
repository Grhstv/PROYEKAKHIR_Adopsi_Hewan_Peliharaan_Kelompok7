<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdopsiEvaluasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Pemantauan pascaadopsi oleh admin. */
class EvaluasiController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');

        $evaluasis = AdopsiEvaluasi::with(['adopsi.user', 'adopsi.hewan', 'pemroses'])
            ->when(array_key_exists((string) $status, AdopsiEvaluasi::STATUS), fn ($query) => $query->where('status', $status))
            ->orderBy('jadwal_at')
            ->paginate(15)
            ->withQueryString();

        return view('evaluasi.index', ['evaluasis' => $evaluasis, 'status' => $status]);
    }

    public function update(Request $request, AdopsiEvaluasi $evaluasi): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(AdopsiEvaluasi::STATUS))],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'jadwal_at' => ['nullable', 'date'],
        ]);

        $evaluasi->update([
            'status' => $data['status'],
            'catatan_petugas' => $data['catatan_admin'] ?? null,
            'jadwal_at' => $data['jadwal_at'] ?? $evaluasi->jadwal_at,
            'petugas_id' => $request->user()->id,
            'dievaluasi_at' => $data['status'] === AdopsiEvaluasi::SELESAI ? now() : $evaluasi->dievaluasi_at,
        ]);

        $evaluasi->load('adopsi.hewan');
        ActivityLog::catat('evaluasi.ubah', 'Memperbarui evaluasi #'.$evaluasi->urutan.' adopsi '.$evaluasi->adopsi->hewan->nama.' ('.$evaluasi->status_label.').', $evaluasi);

        return back()->with('success', 'Evaluasi diperbarui.');
    }
}
