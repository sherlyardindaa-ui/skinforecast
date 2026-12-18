<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSkinProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $profile = $user?->skinProfile;

        $needsConsent = ! $user?->birth_date || ! $user?->privacy_consent_at;

        if ($needsConsent || ! $profile || ! $profile->isComplete()) {
            return redirect()->route('skin-profile.type');
        }

        return $next($request);
    }
}