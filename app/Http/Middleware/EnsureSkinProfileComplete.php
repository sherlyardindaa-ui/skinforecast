<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSkinProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->skinProfile;

        if (! $profile || ! $profile->isComplete()) {
            return redirect()->route('skin-profile.type');
        }

        return $next($request);
    }
}