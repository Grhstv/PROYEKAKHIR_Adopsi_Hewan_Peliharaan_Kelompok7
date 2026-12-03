<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\PenitipanHewan;
use App\Notifications\StatusPenitipanNotification;
use App\Services\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Verifikasi penitipan hewan oleh petugas (admin memakai controller turunan). */
class PenitipanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', PenitipanHewan::MENUNGGU);

        $penitipans = PenitipanHewan::with(['user.adopterProfile', 'kategori', 'pemroses'])
            ->when(in_array($status, [PenitipanHewan::MENUNGGU, PenitipanHewan::DISETUJUI, PenitipanHewan::DITOLAK, PenitipanHewan::DIBATALKAN], true),
                fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penitipan.verifikasi', compact('penitipans', 'status'));
    }

    public function setujui(Request $request, PenitipanHewan $penitipan)
    {
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);

        $galat = DB::transaction(function () use ($penitipan, $data, $request) {
            $p = PenitipanHewan::whereKey($penitipan->id)->lockForUpdate()->firstOrFail();
            if ($p->status !== PenitipanHewan::MENUNGGU) {
                return 'Penitipan ini sudah diproses.';
            }

            // Hewan baru tercatat (dan tampil di katalog) hanya setelah disetujui.
            $hewan = Hewan::create([
                'kategori_id'   => $p->kategori_id,
                'nama'          => $p->nama,
                'ras'           => $p->ras,
                'jenis_kelamin' => $p->jenis_kelamin,
                'umur_bulan'    => $p->umur_bulan,
                'warna'         => $p->warna,
                'deskripsi'     => $p->deskripsi,
                'kesehatan'     => $p->kesehatan,
                'sudah_vaksin'  => $p->sudah_vaksin,
                'sudah_steril'  => $p->sudah_steril,
                'foto'          => $p->foto,
                'status'        => Hewan::TERSEDIA,
                'pemilik_id'    => $p->user_id,
            ]);

            HewanMutation::create([
                'hewan_id'   => $hewan->id,
                'nama_hewan' => $hewan->nama,
                'jenis'      => HewanMutation::DITAMBAHKAN,
                'user_id'    => $request->user()->id,
                'keterangan' => 'Hewan dititipkan oleh '.$p->user->name.' dan disetujui petugas.',
            ]);

            $p->update([
                'status'          => PenitipanHewan::DISETUJUI,
                'catatan_petugas' => $data['catatan'] ?? null,
                'diproses_oleh'   => $request->user()->id,
                'diproses_at'     => now(),
                'hewan_id'        => $hewan->id,
            ]);

            return null;
        });

        if (! $galat) {
            $penitipan->refresh()->load('user');
            ActivityLog::catat('penitipan.status', 'Menyetujui penitipan '.$penitipan->nama.' dari '.$penitipan->user->name.'.', $penitipan);
            Notifikasi::kirim($penitipan->user, new StatusPenitipanNotification($penitipan));
        }

        return back()->with($galat ? 'error' : 'success', $galat ?? 'Penitipan disetujui. Hewan kini tampil di katalog.');
    }

    public function tolak(Request $request, PenitipanHewan $penitipan)
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:500']], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($penitipan->status !== PenitipanHewan::MENUNGGU) {
            return back()->with('error', 'Penitipan ini sudah diproses.');
        }

        if ($penitipan->foto) {
            Storage::disk('public')->delete($penitipan->foto);
        }

        $penitipan->update([
            'status'          => PenitipanHewan::DITOLAK,
            'catatan_petugas' => $data['catatan'],
            'foto'            => null,
            'diproses_oleh'   => $request->user()->id,
            'diproses_at'     => now(),
        ]);

        $penitipan->load('user');
        ActivityLog::catat('penitipan.status', 'Menolak penitipan '.$penitipan->nama.' dari '.$penitipan->user->name.'.', $penitipan);
        Notifikasi::kirim($penitipan->user, new StatusPenitipanNotification($penitipan));

        return back()->with('success', 'Penitipan ditolak.');
    }
}
