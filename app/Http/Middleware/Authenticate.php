<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Stop redirecting to "login" for API requests.
     */
    protected function redirectTo($request): ?string
    {
        // If request expects JSON (API), do NOT redirect.
        return $request->expectsJson() ? null : route('login');
    }
}
