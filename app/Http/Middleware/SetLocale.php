<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Тілді сессиядан алып орнатады: kk (әдепкі) немесе ru
class SetLocale
{
    public const LOCALES = ['kk', 'ru'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', 'kk');
        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : 'kk');

        return $next($request);
    }
}
