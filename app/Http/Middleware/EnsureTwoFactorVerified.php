<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && $user->hasTwoFactorEnabled() && ! $request->session()->get('two_factor_verified', false)) {
            if (! $request->routeIs('two-factor.*') && ! $request->routeIs('logout')) {
                return redirect()->route('two-factor.challenge');
            }
        }

        return $next($request);
    }
}
