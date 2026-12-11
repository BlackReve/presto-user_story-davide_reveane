<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateArticleForm extends Component
{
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
        ];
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
        $this->reset(['title', 'description', 'price', 'category']);
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
