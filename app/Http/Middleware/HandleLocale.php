<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class HandleLocale
{
    /**
     * Handle an incoming request.
     *
     * Sets the application locale from the authenticated user's native
     * language, so the UI follows the language they told us is their own.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->user()?->language?->code;

        if ($code !== null && array_key_exists($code, config('locales.supported'))) {
            App::setLocale($code);
        }

        return $next($request);
    }
}
