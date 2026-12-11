<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Homepage: gli ultimi 6 annunci accettati, dal più recente.
     */
    public function homepage()
    {
        $articles = Article::accepted()->with('category')->latest()->take(6)->get();

        return view('welcome', compact('articles'));
    }

    /**
     * Ricerca full-text (Scout + TNTSearch) per titolo, descrizione e categoria.
     * Nell'indice ci sono solo gli annunci accettati (vedi shouldBeSearchable nel model).
     */
    public function searchArticles(Request $request)
    {
        // il name dell'input del form è "query"
        $query = trim((string) $request->input('query'));

        // ricerca vuota: mostro semplicemente tutti gli annunci
        if ($query === '') {
            return redirect()->route('article.index');
        }

        $articles = Article::search($query)
            ->query(fn ($builder) => $builder->with('category'))
            ->paginate(6)
            ->withQueryString(); // la ricerca resta nei link della paginazione (?query=...&page=2)

        return view('article.searched', compact('articles', 'query'));
    }

    /**
     * Cambio lingua: salvo la lingua scelta in sessione e torno alla pagina di prima.
     * La legge poi SetLocaleMiddleware a ogni richiesta.
     */
    public function setLanguage($lang)
    {
        // accetto solo le lingue previste in config/app.php
        abort_unless(array_key_exists($lang, config('app.available_locales')), 404);

        session(['locale' => $lang]);

        return redirect()->back();
    }
}
