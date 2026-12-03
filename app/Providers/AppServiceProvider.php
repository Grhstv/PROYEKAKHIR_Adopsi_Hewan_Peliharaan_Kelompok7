<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Di Vercel request masuk lewat proxy HTTPS; paksa link/aset memakai https.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['admin.*', 'evaluasi.*', 'laporan.*', 'pdf.*', 'penitipan.*'], function ($view) {
            $view->with('rp', 'admin');
        });

        View::composer('layouts.navigation', function ($view) {
            $view->with('hasAdoptionApplications', auth()->user()?->adopsis()->exists() ?? false);
        });

        // Riwayat aktivitas: login dan logout (hanya guard web).
        Event::listen(Login::class, function (Login $e) {
            if ($e->guard === 'web') {
                ActivityLog::catat('login', $e->user->name.' masuk ke sistem.', null, $e->user);
            }
        });
        Event::listen(Logout::class, function (Logout $e) {
            if ($e->guard === 'web' && $e->user) {
                ActivityLog::catat('logout', $e->user->name.' keluar dari sistem.', null, $e->user);
            }
        });
    }
}
