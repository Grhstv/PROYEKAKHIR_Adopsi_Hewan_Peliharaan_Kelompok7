<?php

namespace App\Http\Controllers;

use App\Models\AmbassadorProfile;
use App\Models\Hewan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AmbassadorController extends Controller
{
    public function create(Request $request): View
    {
        return view('ambassador.apply', ['profile' => $request->user()->ambassadorProfile]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user->ambassadorProfile, 409, 'Pendaftaran Pet Ambassador Anda sudah tercatat.');

        $data = $request->validate([
            'payout_method' => ['required', Rule::in(['bank', 'e_wallet'])],
            'payout_details' => ['required', 'string', 'max:1000'],
            'social_url' => ['required', 'url', 'max:500'],
        ]);

        do {
            $referralCode = Str::upper(Str::random(8));
        } while (AmbassadorProfile::where('referral_code', $referralCode)->exists());

        $profile = $user->ambassadorProfile()->create($data + [
            'referral_code' => $referralCode,
            'status' => 'approved',
        ]);
        $user->assignRole('pet_ambassador');

        return redirect()->route('ambassador.show')->with('success', 'Selamat bergabung sebagai Pet Ambassador!');
    }

    public function show(Request $request): View
    {
        $profile = $request->user()->ambassadorProfile;
        abort_unless($profile, 404);

        $hewans = Hewan::query()->inAdoptionCatalog()->where('status', Hewan::TERSEDIA)->latest()->limit(6)->get();

        return view('ambassador.show', compact('profile', 'hewans'));
    }
}
