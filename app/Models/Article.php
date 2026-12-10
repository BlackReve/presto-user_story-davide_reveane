<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Article extends Model
{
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
