<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Models\AdopsiEvaluasi;
use Illuminate\Http\Request;

/** Adopter memberi pembaruan kondisi hewan pada jadwal evaluasi miliknya. */
class EvaluasiController extends Controller
{
    public function index(Request $request)
    {
        $evaluasis = AdopsiEvaluasi::with('adopsi.hewan')
            ->whereHas('adopsi', fn ($q) => $q->where('user_id', $request->user()->id))
            ->orderBy('jadwal_at')
            ->get();

        return view('evaluasi.saya', compact('evaluasis'));
    }

    public function update(Request $request, AdopsiEvaluasi $evaluasi)
    {
        abort_unless($evaluasi->adopsi->user_id === $request->user()->id, 403);

        if ($evaluasi->status === AdopsiEvaluasi::SELESAI) {
            return back()->with('error', 'Evaluasi ini sudah selesai.');
        }

        $data = $request->validate([
            'laporan_adopter' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'laporan_adopter.required' => 'Ceritakan kondisi hewan saat ini.',
            'laporan_adopter.min'      => 'Laporan minimal :min karakter.',
        ]);

        $evaluasi->update([
            'laporan_adopter' => $data['laporan_adopter'],
            'dilaporkan_at'   => now(),
            'status'          => AdopsiEvaluasi::MENUNGGU_PETUGAS,
        ]);

        return back()->with('success', 'Terima kasih, laporan kondisi hewan terkirim ke petugas.');
    }
}
