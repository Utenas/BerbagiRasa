<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModeMiddleware
{
    public function handle(Request $request, Closure $next, string $mode): Response
    {
        $user = $request->user();
        $hasBusiness = $user && $user->business()->exists();

        if (! $hasBusiness || session('mode') !== $mode) {
            return redirect()->route('dashboard')->with('error', 'Ganti ke Mode UMKM dulu untuk membuka halaman itu.');
        }

        return $next($request);
    }
}
