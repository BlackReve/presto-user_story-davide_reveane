<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeUserRevisor extends Command
{
    /**
     * Nome del comando e parametro: php artisan app:make-user-revisor mario@email.it
     */
    protected $signature = 'app:make-user-revisor {email}';

    protected $description = 'Rende un utente revisore';

    /**
     * Cerca l'utente con quell'email e lo rende revisore.
     */
    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Utente non trovato');

            return self::FAILURE;
        }

        if ($user->is_revisor) {
            $this->info("L'utente {$user->name} è già revisore");

            return self::SUCCESS;
        }

        $user->is_revisor = true;
        $user->save();

        $this->info("L'utente {$user->name} ora è revisore");

        return self::SUCCESS;
    }
}
