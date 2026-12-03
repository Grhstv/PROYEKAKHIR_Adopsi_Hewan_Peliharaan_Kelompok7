<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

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
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        if (! $user instanceof User) {
            throw new \LogicException('The authenticated account is not a User model.');
        }

        $remember = $request->boolean('remember');
        Auth::guard('web')->logout();
        $request->session()->regenerate();
        $request->session()->put([
            OtpController::SESSION_USER => $user->id,
            OtpController::SESSION_REMEMBER => $remember,
        ]);

        try {
            $this->otp->issue($user, $request->ip());
        } catch (Throwable $exception) {
            report($exception);
            $request->session()->forget([
                OtpController::SESSION_USER,
                OtpController::SESSION_REMEMBER,
            ]);

            return redirect()->route('login')
                ->withErrors(['email' => 'Email OTP gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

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
