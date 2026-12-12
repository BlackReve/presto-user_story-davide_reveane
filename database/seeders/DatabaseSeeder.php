<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Popola il database solo con le categorie.
     * Utenti e annunci si creano solo dal sito: registrazione e form "Inserisci annuncio".
     */
    public function run(): void
    {
        $this->call([
            CategoriesSeeder::class,
        ]);
    }
}
