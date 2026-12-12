<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    protected $fillable = ['path'];

    /**
     * Relazione 1-N: una foto appartiene a un solo annuncio.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Indirizzo pubblico della foto, da usare in <img src="...">: $image->url
     * Storage::url() trasforma "images/abc.jpg" in "/storage/images/abc.jpg".
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }
}
