<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravel\Scout\Searchable;

class Article extends Model
{
    // Scout: rende gli annunci ricercabili con la ricerca full-text
    use Searchable;

    // campi che posso riempire con Article::create()
    // (is_accepted e revisor_id NO: li cambia solo il revisore con setAccepted)
    protected $fillable = [
        'title',
        'description',
        'price',
        'category_id',
        'user_id',
    ];

    /**
     * Conversioni automatiche dei tipi.
     */
    protected function casts(): array
    {
        return [
            'is_accepted' => 'boolean',
            'revised_at' => 'datetime',
        ];
    }

    /**
     * Dati che finiscono nell'indice di ricerca: titolo, descrizione e nome della categoria.
     * La categoria è salvata in tutte le lingue del sito: "Elettronica", "Electronics" ed "Electrónica"
     * trovano gli stessi annunci, qualunque lingua stia usando chi cerca.
     */
    public function toSearchableArray(): array
    {
        $categoryNames = collect(array_keys(config('app.available_locales')))
            ->map(fn ($locale) => __("ui.categories.{$this->category?->name}", [], $locale))
            ->unique()
            ->implode(' ');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $categoryNames,
        ];
    }

    /**
     * Solo gli annunci accettati stanno nell'indice: quando un revisore accetta un annuncio
     * (o annulla la decisione) Scout aggiorna l'indice da solo al salvataggio.
     */
    public function shouldBeSearchable(): bool
    {
        return $this->is_accepted === true;
    }

    /**
     * Relazione inversa 1-N: l'annuncio appartiene a un utente.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relazione inversa 1-N: l'annuncio appartiene a una categoria.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relazione 1-N: un annuncio ha tante foto. La prima inserita è la copertina.
     */
    public function images(): HasMany
    {
        return $this->hasMany(Image::class)->orderBy('id');
    }

    /**
     * Foto di copertina (card, I miei annunci): la prima foto, o un segnaposto se non ce ne sono.
     * Uso: $article->cover_url
     */
    public function getCoverUrlAttribute(): string
    {
        $cover = $this->images->first();

        return $cover ? $cover->getUrl(900, 600) : "https://picsum.photos/seed/presto-{$this->id}/900/600";
    }

    /**
     * Elimina l'annuncio insieme ai file delle sue foto: le righe della tabella images
     * le cancella il database (cascadeOnDelete), i file in storage invece vanno tolti a mano.
     * Le foto (originali e ritagli) stanno tutte in storage/app/public/articles/{id}: elimino la cartella.
     */
    public function deleteWithImages(): void
    {
        Storage::disk('public')->deleteDirectory("articles/{$this->id}");
        $this->delete();
    }

    /**
     * Il revisore che ha accettato/rifiutato l'annuncio.
     */
    public function revisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisor_id');
    }

    /**
     * Accetta (true), rifiuta (false) o rimette in revisione (null) l'annuncio
     * e si segna chi l'ha fatto e quando.
     */
    public function setAccepted($value)
    {
        $this->is_accepted = $value;
        $this->revisor_id = is_null($value) ? null : Auth::id();
        $this->revised_at = is_null($value) ? null : now();
        $this->save();

        return true;
    }

    /**
     * Quanti annunci aspettano un revisore (per il numero nella navbar).
     */
    public static function toBeRevisedCount()
    {
        return Article::whereNull('is_accepted')->count();
    }

    /**
     * Scope: solo gli annunci accettati, cioè quelli visibili al pubblico.
     * Uso: Article::accepted()->get()
     */
    #[Scope]
    protected function accepted(Builder $query): void
    {
        $query->where('is_accepted', true);
    }
}
