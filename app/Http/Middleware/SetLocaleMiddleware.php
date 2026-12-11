<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Imposta la lingua del sito a ogni richiesta.
     * 1. la lingua scelta con le bandiere (salvata in sessione);
     * 2. se non ha ancora scelto, la lingua del browser (Arnold arriva già in inglese);
     * 3. altrimenti l'italiano.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('app.available_locales'));

        $localeLanguage = session('locale', $request->getPreferredLanguage($available));

        // sicurezza: accetto solo le lingue previste
        if (! in_array($localeLanguage, $available)) {
            $localeLanguage = 'it';
        }

        App::setLocale($localeLanguage);

        return $next($request);
    }
}
