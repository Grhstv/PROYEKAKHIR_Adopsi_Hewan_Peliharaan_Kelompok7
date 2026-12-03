<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HewanRequest;
use App\Models\ActivityLog;
use App\Models\Hewan;
use App\Models\HewanFoto;
use App\Models\HewanMutation;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HewanController extends Controller
{
    public const MAKS_GALERI = 10;

    public function index(Request $request)
    {
        $hewans = Hewan::with('kategori')
            ->cari($request->input('cari'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->when(in_array($request->input('status'), [Hewan::TERSEDIA, Hewan::TERADOPSI], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.hewan.index', [
            'hewans' => $hewans,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.hewan.create', [
            'hewan' => new Hewan(['status' => Hewan::TERSEDIA, 'jenis_kelamin' => 'jantan']),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(HewanRequest $request)
    {
        $data = $request->dataHewan();
        $data['status'] ??= Hewan::TERSEDIA;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        $hewan = Hewan::create($data);
        HewanMutation::create([
            'hewan_id' => $hewan->id,
            'nama_hewan' => $hewan->nama,
            'jenis' => HewanMutation::DITAMBAHKAN,
            'user_id' => $request->user()->id,
            'keterangan' => 'Hewan ditambahkan ke daftar shelter.',
        ]);

        ActivityLog::catat('hewan.tambah', 'Menambahkan hewan '.$hewan->nama.'.', $hewan);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan ditambahkan.');
    }

    public function edit(Hewan $hewan)
    {
        return view('admin.hewan.edit', [
            'hewan' => $hewan->load('fotos'),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(HewanRequest $request, Hewan $hewan)
    {
        $data = $request->dataHewan();

        if ($request->hasFile('foto')) {
            if ($hewan->foto) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        $hewan->update($data);
        ActivityLog::catat('hewan.ubah', 'Mengubah data hewan '.$hewan->nama.'.', $hewan);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        if ($hewan->adopsis()->exists()) {
            return back()->with('error', 'Hewan ini memiliki riwayat pengajuan adopsi sehingga tidak dapat dihapus.');
        }

        if ($hewan->foto) {
            Storage::disk('public')->delete($hewan->foto);
        }
        HewanMutation::create([
            'hewan_id' => null,
            'nama_hewan' => $hewan->nama,
            'jenis' => HewanMutation::DIHAPUS,
            'user_id' => request()->user()->id,
            'keterangan' => 'Data hewan dihapus dari daftar shelter.',
        ]);
        $hewan->load('fotos')->fotos->each(fn (HewanFoto $f) => Storage::disk('public')->delete($f->path));
        ActivityLog::catat('hewan.hapus', 'Menghapus hewan '.$hewan->nama.'.', null);
        $hewan->delete();

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan dihapus.');
    }

    /** Galeri: unggah beberapa foto sekaligus dengan validasi tipe dan ukuran. */
    public function galeriStore(Request $request, Hewan $hewan)
    {
        $request->validate([
            'galeri' => ['required', 'array', 'max:'.self::MAKS_GALERI],
            'galeri.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'galeri.required' => 'Pilih minimal satu foto.',
            'galeri.max' => 'Maksimal '.self::MAKS_GALERI.' foto per unggahan.',
            'galeri.*.image' => 'Setiap berkas harus berupa gambar.',
            'galeri.*.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'galeri.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
        ]);

        $sisa = self::MAKS_GALERI - $hewan->fotos()->count();
        if (count($request->file('galeri')) > $sisa) {
            return back()->withErrors(['galeri' => "Galeri hanya dapat menampung {$sisa} foto lagi (maksimal ".self::MAKS_GALERI.' foto).']);
        }

        $urutan = (int) $hewan->fotos()->max('urutan');
        foreach ($request->file('galeri') as $berkas) {
            $hewan->fotos()->create(['path' => $berkas->store('hewan/galeri', 'public'), 'urutan' => ++$urutan]);
        }
        ActivityLog::catat('hewan.galeri', 'Menambah foto galeri hewan '.$hewan->nama.'.', $hewan);

        return back()->with('success', 'Foto galeri ditambahkan.');
    }

    public function galeriDestroy(Hewan $hewan, HewanFoto $foto)
    {
        abort_unless($foto->hewan_id === $hewan->id, 404);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();
        ActivityLog::catat('hewan.galeri', 'Menghapus foto galeri hewan '.$hewan->nama.'.', $hewan);

        return back()->with('success', 'Foto galeri dihapus.');
    }
}
