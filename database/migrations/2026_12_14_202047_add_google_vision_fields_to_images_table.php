<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Colonne per i risultati di Google Vision (User Story #7):
     * labels = etichette che descrivono la foto,
     * adult, spoof, medical, violence, racy = quanto è probabile che la foto sia inappropriata
     * (si salva la classe dell'icona di Bootstrap da mostrare al revisore).
     */
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->text('labels')->nullable();
            $table->string('adult')->nullable();
            $table->string('spoof')->nullable();
            $table->string('medical')->nullable();
            $table->string('violence')->nullable();
            $table->string('racy')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['labels', 'adult', 'spoof', 'racy', 'medical', 'violence']);
        });
    }
};
