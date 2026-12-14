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
 * Job (User Story #7): chiede a Google Vision se la foto è inappropriata
 * (adult, spoof, medical, violence, racy) e salva il risultato nella tabella images.
 * È in coda (ShouldQueue): la pubblicazione dell'annuncio non aspetta Google.
 */
class GoogleVisionSafeSearch implements ShouldQueue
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
        // la foto potrebbe essere stata eliminata nel frattempo
        $i = Image::find($this->article_image_id);
        if (! $i) {
            return;
        }

        // contenuto del file come stringa e percorso delle chiavi di Google (file nella root, fuori da git)
        $image = file_get_contents(storage_path('app/public/'.$i->path));
        putenv('GOOGLE_APPLICATION_CREDENTIALS='.base_path('google_credential.json'));

        // client che parla con Google Vision e foto da inviare
        $googleVisionClient = new ImageAnnotatorClient();
        $google_image = new VisionImage([
            'content' => $image,
        ]);

        // tipo di analisi: SafeSearch (contenuti inappropriati)
        $googleFeature = new Feature();
        $googleFeature->setType(Type::SAFE_SEARCH_DETECTION);

        // richiesta: questa foto + questa analisi
        $request = new AnnotateImageRequest();
        $request->setImage($google_image);
        $request->setFeatures([$googleFeature]);

        // la richiesta va in una "busta" (batch) e viene inviata
        $batchRequest = new BatchAnnotateImagesRequest();
        $batchRequest->setRequests([$request]);

        $responseBatch = $googleVisionClient->batchAnnotateImages($batchRequest);

        $response = $responseBatch->getResponses();
        $googleVisionClient->close();

        // probabilità per ogni categoria: un numero da 0 (sconosciuto) a 5 (molto probabile)
        $safeSearchAnnotation = $response[0]->getSafeSearchAnnotation();
        $adult = $safeSearchAnnotation->getAdult();
        $spoof = $safeSearchAnnotation->getSpoof();
        $medical = $safeSearchAnnotation->getMedical();
        $violence = $safeSearchAnnotation->getViolence();
        $racy = $safeSearchAnnotation->getRacy();

        // a ogni numero corrisponde l'icona di Bootstrap da mostrare al revisore
        $likeliHoodName = [
            'text-secondary bi bi-circle-fill',            // 0 sconosciuto
            'text-success bi bi-check-circle-fill',        // 1 molto improbabile
            'text-success bi bi-check-circle-fill',        // 2 improbabile
            'text-warning bi bi-exclamation-circle-fill',  // 3 possibile
            'text-warning bi bi-exclamation-circle-fill',  // 4 probabile
            'text-danger bi bi-dash-circle-fill',          // 5 molto probabile
        ];

        $i->adult = $likeliHoodName[$adult];
        $i->spoof = $likeliHoodName[$spoof];
        $i->medical = $likeliHoodName[$medical];
        $i->violence = $likeliHoodName[$violence];
        $i->racy = $likeliHoodName[$racy];
        $i->save();
    }
}
