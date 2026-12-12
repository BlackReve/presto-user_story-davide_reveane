<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller implements HasMiddleware
{
    /**
     * Middleware del controller: solo gli utenti loggati possono inserire e gestire i propri annunci.
     * Indice, dettaglio e categorie restano pubblici.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['create', 'mine']),
        ];
    }

    /**
     * Pagina "inserisci annuncio": il form vero e proprio è il componente Livewire.
     */
    public function create()
    {
        return view('article.create');
    }

    /**
     * Pagina "I miei annunci": lista degli annunci dell'utente loggato (componente Livewire).
     */
    public function mine()
    {
        return view('article.mine');
    }

    /**
     * Indice di tutti gli annunci accettati, dal più recente, 6 per pagina.
     */
    public function index()
    {
        $articles = Article::accepted()->with(['category', 'images'])->latest()->paginate(6);

        return view('article.index', compact('articles'));
    }

    /**
     * Dettaglio di un annuncio (route model binding: Laravel trova l'annuncio dall'id nell'URL).
     */
    public function show(Article $article)
    {
        // un annuncio non ancora accettato (o rifiutato) lo vedono solo il suo autore e i revisori
        if (! $article->is_accepted && Auth::id() !== $article->user_id && ! Auth::user()?->is_revisor) {
            abort(404);
        }

        // altri annunci accettati della stessa categoria, per continuare a cercare affari simili
        $related = Article::accepted()
            ->with(['category', 'images'])
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('article.show', compact('article', 'related'));
    }

    /**
     * Annunci accettati di una categoria, dal più recente, 6 per pagina.
     */
    public function byCategory(Category $category)
    {
        $articles = $category->articles()->accepted()->with(['category', 'images'])->latest()->paginate(6);

        return view('article.byCategory', compact('articles', 'category'));
    }
}
