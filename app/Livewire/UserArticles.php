<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UserArticles extends Component
{
    /**
     * Elimina un annuncio dell'utente loggato (es. quando ha venduto l'oggetto).
     */
    public function destroy($id)
    {
        // cerco l'annuncio solo tra quelli dell'utente: così nessuno può eliminare gli annunci degli altri
        $article = Auth::user()->articles()->findOrFail($id);

        $title = $article->title;
        // elimino anche i file delle foto, non solo le righe nel database
        $article->deleteWithImages();

        session()->flash('success', __('ui.article_deleted', ['title' => $title]));
    }

    public function render()
    {
        // annunci dell'utente loggato, dal più recente
        $articles = Auth::user()->articles()->with(['category', 'images'])->latest()->get();

        return view('livewire.user-articles', compact('articles'));
    }
}
