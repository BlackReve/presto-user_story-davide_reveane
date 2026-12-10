<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stato dell'annuncio:
     * null  = da revisionare
     * true  = accettato (visibile a tutti)
     * false = rifiutato
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('is_accepted')->nullable()->default(null)->after('price');
        });
    }

    /**
     * Toglie la colonna (rollback).
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('is_accepted');
        });
    }
};
