<?php

namespace App\Providers;

use App\Models\Adopsi;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.partials.sidebar', function (ViewInstance $view): void {
            $pendingAdoptionCount = auth()->user()?->can('kelola pengajuan adopsi')
                ? Adopsi::query()->where('status', Adopsi::MENUNGGU)->count()
                : 0;

            $view->with([
                'pendingAdoptionCount' => $pendingAdoptionCount,
            ]);
        });

        // Di Vercel request masuk lewat proxy HTTPS; paksa link/aset memakai https.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
