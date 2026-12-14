<?php

namespace App\Jobs;

use App\Models\Image;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image as VisionImage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Image\Enums\AlignPosition;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Image as SpatieImage;

/**
 * Job (User Story #8): Google Vision trova i volti nella foto e sopra ognuno
 * metto un'immagine di censura (resources/img/face.png), per la privacy.
 * Lavora sulla foto originale, prima del ritaglio: per questo nel store() è il primo della catena.
 */
class RemoveFaces implements ShouldQueue
{
    use Queueable;

    // id della foto da analizzare
    private $article_image_id;

    public function __construct($article_image_id)
    {
        $this->article_image_id = $article_image_id;
    }

    public function handle(): void
    {
        $i = Image::find($this->article_image_id);
        if (! $i) {
            return;
        }

        // percorso completo della foto originale e suo contenuto
        $src = storage_path('app/public/'.$i->path);
        $image = file_get_contents($src);
        putenv('GOOGLE_APPLICATION_CREDENTIALS='.base_path('google_credential.json'));

        $googleVisionClient = new ImageAnnotatorClient();
        $google_image = new VisionImage([
            'content' => $image,
        ]);

        // tipo di analisi: riconoscimento dei volti
        $googleFeature = new Feature();
        $googleFeature->setType(Type::FACE_DETECTION);

        $request = new AnnotateImageRequest();
        $request->setImage($google_image);
        $request->setFeatures([$googleFeature]);

        $batchRequest = new BatchAnnotateImagesRequest();
        $batchRequest->setRequests([$request]);

        $responseBatch = $googleVisionClient->batchAnnotateImages($batchRequest);
        $response = $responseBatch->getResponses()[0];
        $faces = $response->getFaceAnnotations();

        foreach ($faces as $face) {
            // i 4 angoli del rettangolo (bounding box) che contiene il volto: [x, y]
            $vertices = $face->getBoundingPoly()->getVertices();
            $bounds = [];
            foreach ($vertices as $vertex) {
                $bounds[] = [$vertex->getX(), $vertex->getY()];
            }

            // larghezza e altezza del volto: angolo in basso a destra (2) meno angolo in alto a sinistra (0)
            $w = $bounds[2][0] - $bounds[0][0];
            $h = $bounds[2][1] - $bounds[0][1];

            // carico la foto con Spatie e ci metto sopra l'immagine di censura, grande quanto il volto
            $image = SpatieImage::useImageDriver(ImageDriver::Gd)->load($src);

            $image->watermark(
                base_path('resources/img/face.png'),
                AlignPosition::TopLeft,
                paddingX: $bounds[0][0],
                paddingY: $bounds[0][1],
                width: $w,
                height: $h,
                fit: Fit::Stretch
            );

            // salvo sopra l'originale: al volto successivo ricarico la foto con questa censura già applicata
            $image->save($src);
        }

        $googleVisionClient->close();
    }
}
