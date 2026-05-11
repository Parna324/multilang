<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $languages = array_keys(config('languages', []));

        if ($request->filled('language') && in_array($request->query('language'), $languages, true)) {
            session()->put('locale', $request->query('language'));
        }

        if (session()->has('locale') && in_array(session('locale'), $languages, true)) {
            app()->setLocale(session('locale'));
        }

        return $next($request);
    }
}
