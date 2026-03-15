<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang')
            ?? $request->cookie('locale')
            ?? session('locale')
            ?? config('app.locale');

        if (!in_array($locale, ['vi', 'en'])) {
            $locale = 'vi';
        }

        app()->setLocale($locale);
        session(['locale' => $locale]);

        $response = $next($request);

        if ($request->query('lang')) {
            $response->cookie('locale', $locale, 60 * 24 * 30); // 30 days
        }

        return $response;
    }
}
