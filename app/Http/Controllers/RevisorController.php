<?php

namespace App\Http\Controllers;

use App\Mail\BecomeRevisor;
use App\Mail\RevisorWelcome;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class RevisorController extends Controller
{
    /**
     * Dashboard del revisore: un annuncio alla volta, dal meno recente.
     */
    public function index()
    {
        // primo annuncio ancora da revisionare (is_accepted null), escludendo quelli del revisore stesso:
        // nessuno deve poter approvare i propri annunci
        $article_to_check = Article::with(['category', 'user'])
            ->whereNull('is_accepted')
            ->where('user_id', '!=', Auth::id())
            ->oldest()
            ->first();

        // il lavoro del revisore: quanti annunci ha revisionato oggi e in totale
        $stats = [
            'queue' => Article::toBeRevisedCount(),
            'today' => Article::where('revisor_id', Auth::id())->whereDate('revised_at', today())->count(),
            'total' => Article::where('revisor_id', Auth::id())->count(),
        ];

        // l'ultima operazione fatta, se c'è, per il bottone "annulla"
        $last_revised = Article::find(session('last_revised_id'));

        return view('revisor.index', compact('article_to_check', 'stats', 'last_revised'));
    }

    /**
     * Accetta un annuncio: da ora è visibile a tutti.
     */
    public function accept(Article $article)
    {
        return $this->revise($article, true);
    }

    /**
     * Rifiuta un annuncio: non sarà visibile al pubblico.
     */
    public function reject(Article $article)
    {
        return $this->revise($article, false);
    }

    /**
     * Logica comune ad accetta e rifiuta.
     */
    private function revise(Article $article, bool $accepted)
    {
        // se un altro revisore l'ha già valutato nel frattempo, non lo tocco
        if (! is_null($article->is_accepted)) {
            return redirect()->route('revisor.index')->with('errorMessage', "L'annuncio \"{$article->title}\" è già stato revisionato.");
        }

        // il revisore non può valutare i propri annunci
        if ($article->user_id === Auth::id()) {
            return redirect()->route('revisor.index')->with('errorMessage', 'Non puoi revisionare un tuo annuncio.');
        }

        $article->setAccepted($accepted);

        // mi segno l'ultima operazione, così si può annullare
        session(['last_revised_id' => $article->id]);

        $action = $accepted ? 'accettato' : 'rifiutato';

        return redirect()->route('revisor.index')->with('message', "Hai $action l'annuncio \"{$article->title}\".");
    }

    /**
     * EXTRA: annulla l'ultima operazione e rimette l'annuncio in revisione.
     */
    public function undo()
    {
        $article = Article::find(session('last_revised_id'));

        // si può annullare solo un'operazione fatta da me e non ancora annullata
        if (! $article || $article->revisor_id !== Auth::id()) {
            return redirect()->route('revisor.index')->with('errorMessage', 'Non ci sono operazioni da annullare.');
        }

        $article->setAccepted(null);
        session()->forget('last_revised_id');

        return redirect()->route('revisor.index')->with('message', "Operazione annullata: \"{$article->title}\" è di nuovo da revisionare.");
    }

    /**
     * Pagina "Lavora con noi".
     */
    public function workWithUs()
    {
        return view('revisor.work-with-us');
    }

    /**
     * Invia all'amministratore la richiesta di diventare revisore.
     */
    public function becomeRevisor(Request $request)
    {
        $user = Auth::user();

        if ($user->is_revisor) {
            return redirect()->route('revisor.index')->with('message', 'Sei già un revisore!');
        }

        $data = $request->validate(
            ['motivation' => 'required|min:20|max:1000'],
            [
                'motivation.required' => 'Raccontaci perché vuoi entrare nel team',
                'motivation.min' => 'Scrivi almeno :min caratteri',
                'motivation.max' => 'Puoi scrivere al massimo :max caratteri',
            ],
        );

        // link firmato: funziona solo se generato da noi (nessuno può inventarselo per diventare revisore da solo)
        // e scade dopo 7 giorni
        $link = URL::temporarySignedRoute('make.revisor', now()->addDays(7), ['user' => $user]);

        Mail::to(config('mail.admin_address'))->send(new BecomeRevisor($user, $data['motivation'], $link));

        return redirect()->route('homepage')->with('message', 'Richiesta inviata! Ti scriveremo appena il team l\'avrà valutata.');
    }

    /**
     * Rende un utente revisore: è il link che l'amministratore clicca nella mail.
     */
    public function makeRevisor(User $user)
    {
        // uso il comando d'automazione creato prima
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);

        // avviso l'utente che è stato accettato
        Mail::to($user->email)->send(new RevisorWelcome($user));

        return redirect()->route('homepage')->with('message', "{$user->name} ora è un revisore.");
    }
}
