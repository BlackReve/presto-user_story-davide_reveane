<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chi ha revisionato l'annuncio e quando:
     * serve per annullare l'ultima operazione e per mostrare al revisore il suo lavoro.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // se il revisore viene eliminato, l'annuncio resta e il campo torna null
            $table->foreignId('revisor_id')->nullable()->after('is_accepted')->constrained('users')->nullOnDelete();
            $table->timestamp('revised_at')->nullable()->after('revisor_id');
        });
    }

    /**
     * Toglie le colonne (rollback).
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('revisor_id');
            $table->dropColumn('revised_at');
        });
    }
};
