<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // la paginazione di Laravel di default usa Tailwind: le dico di usare Bootstrap 5
        Paginator::useBootstrapFive();

        // rendo le categorie disponibili in tutte le viste (es. navbar),
        // solo se la tabella esiste già (altrimenti le migrazioni andrebbero in errore).
        // withCount aggiunge articles_count: quanti annunci accettati ha ogni categoria
        if (Schema::hasTable('categories')) {
            View::share('categories', Category::withCount(['articles' => fn ($query) => $query->accepted()])->orderBy('name')->get());
        }
    }
}
