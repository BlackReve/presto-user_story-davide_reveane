<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use TeamTNT\TNTSearch\Exceptions\IndexNotFoundException;

class PublicController extends Controller
{
    /**
     * Homepage: gli ultimi 6 annunci accettati, dal più recente.
     */
    public function homepage()
    {
        $articles = Article::accepted()->with(['category', 'images'])->latest()->take(6)->get();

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

        try {
            $articles = Article::search($query)
                ->query(fn ($builder) => $builder->with(['category', 'images']))
                ->paginate(6)
                ->withQueryString(); // la ricerca resta nei link della paginazione (?query=...&page=2)
        } catch (IndexNotFoundException $e) {
            // l'indice (storage/articles.index) nasce col primo annuncio inserito:
            // prima di allora non c'è niente da trovare, quindi mostro "nessun risultato" invece di un errore
            $articles = new LengthAwarePaginator([], 0, 6);
        }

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
