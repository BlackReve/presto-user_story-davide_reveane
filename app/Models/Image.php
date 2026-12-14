<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    protected $fillable = ['path'];

    /**
     * Casting: le etichette di Google Vision (User Story #7) sono salvate come testo nel database,
     * ma in PHP le uso come array (Laravel le converte da solo in entrambe le direzioni).
     */
    protected function casts(): array
    {
        return [
            'labels' => 'array',
        ];
    }

    /**
     * Relazione 1-N: una foto appartiene a un solo annuncio.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Metodo statico: si chiama sulla classe, Image::getUrlByFilePath(...).
     * Senza misure restituisce l'URL della foto originale,
     * con le misure quello della versione ritagliata dal job ResizeImage.
     */
    public static function getUrlByFilePath($filePath, $w = null, $h = null)
    {
        if (! $w && ! $h) {
            return Storage::url($filePath);
        }

        $path = dirname($filePath);
        $filename = basename($filePath);
        $file = "{$path}/crop_{$w}x{$h}_{$filename}";

        return Storage::url($file);
    }

    /**
     * Si chiama su una foto: $image->getUrl(900, 600)
     */
    public function getUrl($w = null, $h = null)
    {
        return self::getUrlByFilePath($this->path, $w, $h);
    }
}
