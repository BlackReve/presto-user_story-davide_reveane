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

/**
 * Job (User Story #7): chiede a Google Vision cosa c'è nella foto (etichette, es. "Guitar", "Wood")
 * e le salva nella colonna labels della tabella images. È in coda come gli altri job.
 */
class GoogleVisionLabelImage implements ShouldQueue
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

        $image = file_get_contents(storage_path('app/public/'.$i->path));
        putenv('GOOGLE_APPLICATION_CREDENTIALS='.base_path('google_credential.json'));

        $googleVisionClient = new ImageAnnotatorClient();
        $google_image = new VisionImage([
            'content' => $image,
        ]);

        // tipo di analisi: etichette (oggetti e scene nella foto)
        $googleFeature = new Feature();
        $googleFeature->setType(Type::LABEL_DETECTION);

        $request = new AnnotateImageRequest();
        $request->setImage($google_image);
        $request->setFeatures([$googleFeature]);

        $batchRequest = new BatchAnnotateImagesRequest();
        $batchRequest->setRequests([$request]);

        $responseBatch = $googleVisionClient->batchAnnotateImages($batchRequest);
        $response = $responseBatch->getResponses()[0];

        $labels = $response->getLabelAnnotations();

        // tengo solo la descrizione di ogni etichetta; grazie al cast in Image vengono salvate come array
        if ($labels) {
            $result = [];
            foreach ($labels as $label) {
                $result[] = $label->getDescription();
            }
            $i->labels = $result;
            $i->save();
        }
        $googleVisionClient->close();
    }
}
