<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\PenitipanHewan;
use App\Notifications\StatusPenitipanNotification;
use App\Services\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Pengelolaan permohonan penitipan lama khusus admin. */
class PenitipanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', PenitipanHewan::MENUNGGU);

        $penitipans = PenitipanHewan::with(['user.adopterProfile', 'kategori', 'pemroses'])
            ->when(in_array($status, [PenitipanHewan::MENUNGGU, PenitipanHewan::DISETUJUI, PenitipanHewan::DITOLAK, PenitipanHewan::DIBATALKAN], true),
                fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penitipan.verifikasi', compact('penitipans', 'status'));
    }

    public function setujui(Request $request, PenitipanHewan $penitipan): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:500']]);

        $error = DB::transaction(function () use ($penitipan, $data, $request) {
            $record = PenitipanHewan::whereKey($penitipan->id)->lockForUpdate()->firstOrFail();
            if ($record->status !== PenitipanHewan::MENUNGGU) {
                return 'Penitipan ini sudah diproses.';
            }
            $record->loadMissing('user');

            $hewan = Hewan::create([
                'kategori_id' => $record->kategori_id,
                'nama' => $record->nama,
                'ras' => $record->ras,
                'jenis_kelamin' => $record->jenis_kelamin,
                'umur_bulan' => $record->umur_bulan,
                'warna' => $record->warna,
                'deskripsi' => $record->deskripsi,
                'kesehatan' => $record->kesehatan,
                'sudah_vaksin' => $record->sudah_vaksin,
                'sudah_steril' => $record->sudah_steril,
                'tipe_iklan' => $record->tipe_iklan,
                'harga' => $record->harga,
                'lokasi' => $record->lokasi,
                'kontak_wa' => $record->kontak_wa,
                'foto' => $record->foto,
                'status' => Hewan::TERSEDIA,
                'pemilik_id' => $record->user_id,
            ]);

            HewanMutation::create([
                'hewan_id' => $hewan->id,
                'nama_hewan' => $hewan->nama,
                'jenis' => HewanMutation::DITAMBAHKAN,
                'user_id' => $request->user()->id,
                'keterangan' => 'Hewan dititipkan oleh '.$record->user->name.' dan disetujui admin.',
            ]);

            $record->update([
                'status' => PenitipanHewan::DISETUJUI,
                'catatan_petugas' => $data['catatan_admin'] ?? null,
                'diproses_oleh' => $request->user()->id,
                'diproses_at' => now(),
                'hewan_id' => $hewan->id,
            ]);

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        $penitipan->refresh()->load('user');
        ActivityLog::catat('penitipan.status', 'Menyetujui penitipan '.$penitipan->nama.' dari '.$penitipan->user->name.'.', $penitipan);
        Notifikasi::kirim($penitipan->user, new StatusPenitipanNotification($penitipan));

        return back()->with('success', 'Penitipan disetujui. Hewan kini tampil di katalog.');
    }

    public function tolak(Request $request, PenitipanHewan $penitipan): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:500']], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $result = DB::transaction(function () use ($penitipan, $data, $request) {
            $record = PenitipanHewan::whereKey($penitipan->id)->lockForUpdate()->firstOrFail();
            if ($record->status !== PenitipanHewan::MENUNGGU) {
                return ['error' => 'Penitipan ini sudah diproses.', 'foto' => null];
            }

            $foto = $record->foto;
            $record->update([
                'status' => PenitipanHewan::DITOLAK,
                'catatan_petugas' => $data['catatan_admin'],
                'foto' => null,
                'diproses_oleh' => $request->user()->id,
                'diproses_at' => now(),
            ]);

            return ['error' => null, 'foto' => $foto];
        });

        if ($result['error']) {
            return back()->with('error', $result['error']);
        }

        if ($result['foto']) {
            Storage::disk('public')->delete($result['foto']);
        }

        $penitipan->refresh()->load('user');
        ActivityLog::catat('penitipan.status', 'Menolak penitipan '.$penitipan->nama.' dari '.$penitipan->user->name.'.', $penitipan);
        Notifikasi::kirim($penitipan->user, new StatusPenitipanNotification($penitipan));

        return back()->with('success', 'Penitipan ditolak.');
    }
}
