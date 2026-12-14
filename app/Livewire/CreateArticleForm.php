<?php

namespace App\Livewire;

use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use App\Jobs\RemoveFaces;
use App\Jobs\ResizeImage;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateArticleForm extends Component
{
    // permette a Livewire di ricevere file dal form (User Story #5)
    use WithFileUploads;

    // proprietà collegate ai campi del form con wire:model
    // con #[Validate] Livewire 3 valida il campo appena cambia
    #[Validate('required|min:5|max:100')]
    public $title = '';

    #[Validate('required|min:10|max:2000')]
    public $description = '';

    #[Validate('required|numeric|min:0|max:99999999')]
    public $price = '';

    #[Validate('required|exists:categories,id')]
    public $category = '';

    // l'annuncio appena creato
    public $article;

    // foto scelte per l'annuncio (anteprima + salvataggio); la prima è la copertina
    public $images = [];

    // foto appena selezionate nell'input file (wire:model): vengono aggiunte a $images
    public $temporary_images;

    // cambia a ogni selezione: serve a svuotare l'input file (vedi wire:key nella vista)
    public $fileInputKey = 0;

    // numero massimo di foto per annuncio
    public const MAX_IMAGES = 6;

    /**
     * Messaggi di errore personalizzati.
     */
    protected function messages()
    {
        return [
            'title.required' => __('ui.val_title_required'),
            'title.min' => __('ui.val_title_min'),
            'title.max' => __('ui.val_title_max'),
            'description.required' => __('ui.val_description_required'),
            'description.min' => __('ui.val_description_min'),
            'description.max' => __('ui.val_description_max'),
            'price.required' => __('ui.val_price_required'),
            'price.numeric' => __('ui.val_price_numeric'),
            'price.min' => __('ui.val_price_min'),
            'price.max' => __('ui.val_price_max'),
            'category.required' => __('ui.val_category_required'),
            'category.exists' => __('ui.val_category_exists'),
            'temporary_images.*.image' => __('ui.val_image_type'),
            'temporary_images.*.max' => __('ui.val_image_size'),
            'temporary_images.max' => __('ui.val_images_max', ['max' => self::MAX_IMAGES]),
        ];
    }

    /**
     * Hook di Livewire "updated" + nome della proprietà: parte da solo ogni volta che
     * l'utente seleziona delle foto. Le controllo e le aggiungo a quelle già scelte.
     */
    public function updatedTemporaryImages()
    {
        // posti ancora liberi: si possono scegliere le foto in più volte, ma in tutto al massimo 6
        $free = self::MAX_IMAGES - count($this->images);

        try {
            $this->validate([
                'temporary_images.*' => 'image|max:1024', // ogni file: solo immagini, max 1 MB
                'temporary_images' => 'max:'.$free,      // tutto il gruppo: non più dei posti liberi
            ]);

            foreach ($this->temporary_images as $image) {
                $this->images[] = $image;
            }
        } finally {
            // in ogni caso (foto aggiunte o errore) svuoto l'input file: cambiando la sua wire:key
            // Livewire lo ridisegna vuoto, pronto per aggiungere altre foto
            $this->reset('temporary_images');
            $this->fileInputKey++;
        }
    }

    /**
     * Toglie una foto dall'anteprima (non verrà salvata).
     */
    public function removeImage($key)
    {
        if (in_array($key, array_keys($this->images))) {
            unset($this->images[$key]);
            // rinumero le chiavi (0, 1, 2...) così la prima resta sempre la copertina
            $this->images = array_values($this->images);
        }
    }

    /**
     * Sposta una foto al primo posto: diventa la copertina dell'annuncio.
     */
    public function makeCover($key)
    {
        if (in_array($key, array_keys($this->images))) {
            $cover = $this->images[$key];
            unset($this->images[$key]);
            array_unshift($this->images, $cover);
        }
    }

    /**
     * Salva il nuovo annuncio collegandolo all'utente loggato e alla categoria scelta.
     */
    public function store()
    {
        // se qualcosa non va si ferma qui e mostra gli errori nel form
        $this->validate();

        // creo l'annuncio passando dalla relazione: user_id viene compilato in automatico
        $this->article = Auth::user()->articles()->create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category,
        ]);

        // salvo ogni foto con il File Storage di Laravel, in una cartella per annuncio:
        // storage/app/public/articles/{id}. Nella tabella images resta solo il percorso.
        if (count($this->images) > 0) {
            foreach ($this->images as $image) {
                $newFileName = "articles/{$this->article->id}";
                $newImage = $this->article->images()->create(['path' => $image->store($newFileName, 'public')]);
                // catena di job in coda (User Story #8): la pubblicazione non aspetta.
                // withChain: ogni job parte solo quando il precedente è finito, in quest'ordine:
                // 1. RemoveFaces copre i volti sull'originale (US8)
                // 2. ResizeImage ritaglia la foto già censurata (US6)
                // 3-4. controlli di Google Vision (US7)
                RemoveFaces::withChain([
                    new ResizeImage($newImage->path, 900, 600),
                    new GoogleVisionSafeSearch($newImage->id),
                    new GoogleVisionLabelImage($newImage->id),
                ])->dispatch($newImage->id);
            }

            // cancello la cartella dei file temporanei di Livewire.
            // Nella guida è storage/app/livewire-tmp: da Laravel 11 i file privati stanno in storage/app/private
            File::deleteDirectory(storage_path('app/private/livewire-tmp'));
        }

        // messaggio di conferma
        session()->flash('success', __('ui.article_created', ['title' => $this->article->title]));

        // svuoto il form
        $this->cleanForm();

        // avviso la pagina: il browser risale fino al messaggio di conferma
        $this->dispatch('article-created');
    }

    /**
     * Svuota i campi del form dopo il salvataggio.
     */
    protected function cleanForm()
    {
        $this->reset(['title', 'description', 'price', 'category', 'images', 'temporary_images']);
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
