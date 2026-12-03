<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RescuerPetController extends Controller
{
    public function index(Request $request): View
    {
        $hewans = Hewan::with('kategori')
            ->where('rescuer_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('rescuer.pets', [
            'hewans' => $hewans,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->petRules());

        $data['rescuer_id'] = $request->user()->id;
        $data['sudah_vaksin'] = $request->boolean('sudah_vaksin');
        $data['sudah_steril'] = $request->boolean('sudah_steril');
        $data['moderation_status'] = 'pending_review';
        $data['status'] = Hewan::TERSEDIA;
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        Hewan::create($data);

        return back()->with('success', 'Profil hewan dikirim untuk moderasi Admin sebelum ditampilkan.');
    }

    public function edit(Request $request, int $hewan): View
    {
        $hewan = Hewan::where('rescuer_id', $request->user()->id)->findOrFail($hewan);

        return view('rescuer.pet-edit', [
            'hewan' => $hewan,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, int $hewan): RedirectResponse
    {
        $hewan = Hewan::where('rescuer_id', $request->user()->id)->findOrFail($hewan);
        $data = $request->validate($this->petRules());

        $data['sudah_vaksin'] = $request->boolean('sudah_vaksin');
        $data['sudah_steril'] = $request->boolean('sudah_steril');
        $data['moderation_status'] = 'pending_review';
        $data['moderation_reason'] = null;
        if ($request->hasFile('foto')) {
            if ($hewan->foto) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }
        $hewan->update($data);

        return redirect()->route('rescuer.pets.index')->with('success', 'Perubahan profil dikirim kembali untuk moderasi Admin.');
    }

    private function petRules(): array
    {
        return [
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:100'],
            'ras' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['jantan', 'betina'])],
            'umur_bulan' => ['required', 'integer', 'min:0', 'max:1000'],
            'warna' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kesehatan' => ['required', 'string', 'max:500'],
            'karakter' => ['required', 'string', 'max:500'],
            'sudah_vaksin' => ['nullable', 'boolean'],
            'sudah_steril' => ['nullable', 'boolean'],
            'adoption_fee' => ['required', 'integer', 'min:0', 'max:100000000'],
            'foto' => ['nullable', 'image', 'max:5120'],
            'not_protected' => ['accepted'],
        ];
    }
}
