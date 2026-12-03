<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Adopsi;
use Illuminate\Http\Request;

/** Riwayat pekerjaan petugas yang sedang login: pengajuan yang diproses dan aktivitasnya. */
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->user()->id;

        return view('petugas.riwayat', [
            'diproses'  => Adopsi::with(['user', 'hewan'])->where('diproses_oleh', $id)->latest('diproses_at')->paginate(10, ['*'], 'p_diproses'),
            'aktivitas' => ActivityLog::where('user_id', $id)->latest('id')->paginate(10, ['*'], 'p_aktivitas'),
        ]);
    }
}
