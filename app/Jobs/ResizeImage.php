<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Image\Enums\CropPosition;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Enums\Unit;
use Spatie\Image\Image;

/**
 * Job (lavoro in coda): crea la versione ritagliata di una foto.
 * Implementa ShouldQueue, quindi non parte durante la richiesta dell'utente:
 * viene salvato nella tabella "jobs" e lo esegue "php artisan queue:work" in background.
 */
class ResizeImage implements ShouldQueue
{
    use Queueable;

    // larghezza e altezza del ritaglio, nome e cartella del file originale
    private $w;
    private $h;
    private $fileName;
    private $path;

    public function __construct($filePath, $w, $h)
    {
        $this->path = dirname($filePath);      // es. "articles/19"
        $this->fileName = basename($filePath); // es. "abc.jpg"
        $this->w = $w;
        $this->h = $h;
    }

    public function handle(): void
    {
        $w = $this->w;
        $h = $this->h;
        $srcPath = storage_path().'/app/public/'.$this->path.'/'.$this->fileName;
        $destPath = storage_path().'/app/public/'.$this->path."/crop_{$w}x{$h}_".$this->fileName;

        // carico la foto originale, ritaglio $w x $h dal centro,
        // aggiungo il logo di Presto come watermark (User Story #9) e salvo il ritaglio accanto all'originale
        Image::useImageDriver(ImageDriver::Gd)->load($srcPath)
            ->crop($w, $h, CropPosition::Center)
            ->watermark(
                base_path('resources/img/watermark.png'),
                width: 150,
                height: 150,
                paddingX: 5,
                paddingY: 5,
                paddingUnit: Unit::Percent
            )
            ->save($destPath);
    }
}
