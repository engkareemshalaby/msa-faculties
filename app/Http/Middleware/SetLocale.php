<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('cms.supported_locales', ['en' => [], 'ar' => []]));

        $locale = $request->session()->get('locale');

        if (! $locale && Auth::check()) {
            $locale = Auth::user()->locale;
        }

        if (! $locale) {
            $locale = $request->cookie('msa_locale');
        }

        if (! in_array($locale, $supported, true)) {
            $locale = (string) config('app.locale', 'en');
        }

        App::setLocale($locale);
        $request->session()->put('locale', $locale);

        View::share('currentLocale', $locale);
        View::share('isRtl', $locale === 'ar');

        return $next($request);
    }
}
