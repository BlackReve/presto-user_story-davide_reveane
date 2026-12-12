<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabella delle foto: ogni foto appartiene a un annuncio (relazione 1-N).
     */
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            // percorso del file nel disco "public" (es. images/abc123.jpg)
            $table->string('path');
            // se l'annuncio viene eliminato, spariscono anche le righe delle sue foto
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
