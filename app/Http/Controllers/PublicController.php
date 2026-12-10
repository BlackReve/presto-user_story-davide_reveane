<?php

namespace App\Http\Controllers;

use App\Models\Article;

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
}
