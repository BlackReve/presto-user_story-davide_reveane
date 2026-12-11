<?php

use App\Http\Middleware\IsRevisor;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // alias per proteggere le rotte dei revisori: ->middleware('isRevisor')
        $middleware->alias([
            'isRevisor' => IsRevisor::class,
        ]);

        // la lingua va impostata in ogni pagina: aggiungo il middleware al gruppo "web"
        $middleware->web(append: [
            SetLocaleMiddleware::class,
        ]);

        // deve girare prima di SubstituteBindings: se un annuncio non esiste,
        // la pagina 404 è già nella lingua scelta (la sessione è già avviata a quel punto)
        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: SetLocaleMiddleware::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
