<?php

namespace App\Http\Middleware;

use App\Models\RescuerApplication;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedRescuer
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless(
            $user && $user->hasRole('rescuer')
                && $user->rescuerApplication?->status === RescuerApplication::APPROVED,
            403,
            'Fitur ini hanya tersedia untuk Rescuer/Shelter yang sudah diverifikasi.'
        );

        return $next($request);
    }
}
