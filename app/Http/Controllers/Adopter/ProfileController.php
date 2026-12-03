<?php

namespace App\Http\Controllers\Adopter;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdopterProfileRequest;
use App\Models\ActivityLog;
use App\Models\AdopterProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Profil adopter milik sendiri. Data pribadi hanya dapat dibuka pemilik dan staf berwenang. */
class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profile = $request->user()->adopterProfile ?? new AdopterProfile(['user_id' => $request->user()->id]);

        return view('adopter.profile.show', ['profile' => $profile, 'user' => $request->user()]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->adopterProfile ?? new AdopterProfile([
            'user_id'      => $user->id,
            'nama_lengkap' => $user->name,
        ]);

        return view('adopter.profile.edit', ['profile' => $profile, 'user' => $user]);
    }

    public function update(AdopterProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('foto_lingkungan');

        $profile = $user->adopterProfile ?? new AdopterProfile(['user_id' => $user->id]);

        if ($request->hasFile('foto_lingkungan')) {
            if ($profile->foto_lingkungan) {
                Storage::disk('local')->delete($profile->foto_lingkungan);
            }
            // Disk privat: foto tidak dapat diakses lewat URL publik.
            $data['foto_lingkungan'] = $request->file('foto_lingkungan')->store('adopter-lingkungan', 'local');
        }

        $profile->fill($data)->save();

        ActivityLog::catat('adopter.ubah', 'Adopter '.$user->name.' memperbarui profilnya.', $profile);

        $redirect = session()->pull('url.profil_kembali');

        return redirect($redirect ?: route('adopter.profile.show'))
            ->with('success', $profile->isComplete()
                ? 'Profil adopter tersimpan dan sudah lengkap.'
                : 'Profil tersimpan, tetapi masih ada data yang belum lengkap.');
    }

    /** Foto lingkungan: hanya pemilik atau staf dengan izin "lihat detail adopter". */
    public function foto(Request $request, AdopterProfile $profile): StreamedResponse
    {
        $boleh = $request->user()->id === $profile->user_id || $request->user()->can('lihat detail adopter');
        abort_unless($boleh && $profile->foto_lingkungan && Storage::disk('local')->exists($profile->foto_lingkungan), 404);

        return Storage::disk('local')->response($profile->foto_lingkungan);
    }
}
