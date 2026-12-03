<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(private OtpService $otp) {}

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Langkah 1 login: validasi email + password, lalu kirim OTP ke email.
     * Sesi login baru dibuat setelah OTP diverifikasi (OtpController@store).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $user = $request->validateCredentials();

        if (! config('otp.enabled')) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        }

        if ($this->otp->sendLimitReached($user)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Batas pengiriman kode OTP per jam tercapai. Coba lagi nanti.']);
        }

        try {
            $this->otp->issue($user, $request->ip());
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Kode OTP gagal dikirim ke email. Coba lagi beberapa saat lagi.']);
        }

        $request->session()->regenerate();
        $request->session()->put(OtpController::SESSION_USER, $user->id);
        $request->session()->put(OtpController::SESSION_REMEMBER, $request->boolean('remember'));

        return redirect()->route('otp.verify');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
