<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// cambio lingua (form con le bandiere in navbar)
Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');

// ricerca full-text degli annunci
Route::get('/ricerca/annunci', [PublicController::class, 'searchArticles'])->name('article.search');

// indice di tutti gli annunci
Route::get('/annunci', [ArticleController::class, 'index'])->name('article.index');

// inserimento annuncio (protetta dal middleware auth nel controller)
Route::get('/annunci/crea', [ArticleController::class, 'create'])->name('article.create');

// annunci dell'utente loggato (protetta dal middleware auth nel controller)
Route::get('/annunci/miei', [ArticleController::class, 'mine'])->name('article.mine');

// dettaglio di un annuncio: va DOPO /annunci/crea e /annunci/miei,
// altrimenti "crea" e "miei" verrebbero presi come id di un annuncio
Route::get('/annunci/{article}', [ArticleController::class, 'show'])->name('article.show');

// annunci di una categoria
Route::get('/categorie/{category}', [ArticleController::class, 'byCategory'])->name('article.byCategory');

// --- Revisori ---

// dashboard e azioni del revisore (solo per revisori: middleware isRevisor)
Route::middleware('isRevisor')->group(function () {
    Route::get('/revisore', [RevisorController::class, 'index'])->name('revisor.index');
    // PATCH: aggiorno solo una parte dell'annuncio (lo stato)
    Route::patch('/revisore/accetta/{article}', [RevisorController::class, 'accept'])->name('revisor.accept');
    Route::patch('/revisore/rifiuta/{article}', [RevisorController::class, 'reject'])->name('revisor.reject');
    Route::patch('/revisore/annulla', [RevisorController::class, 'undo'])->name('revisor.undo');
});

// "Lavora con noi": la pagina la vedono tutti, la richiesta la manda solo chi è loggato
Route::get('/lavora-con-noi', [RevisorController::class, 'workWithUs'])->name('revisor.workWithUs');
Route::post('/lavora-con-noi', [RevisorController::class, 'becomeRevisor'])->middleware('auth')->name('revisor.becomeRevisor');

// link della mail all'amministratore: funziona solo con la firma valida (middleware signed)
Route::get('/rendi-revisore/{user}', [RevisorController::class, 'makeRevisor'])->middleware('signed')->name('make.revisor');
