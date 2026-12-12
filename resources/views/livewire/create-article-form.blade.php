{{-- quando Livewire lancia l'evento article-created, la pagina risale fino al messaggio di conferma --}}
<form wire:submit="store" class="form-box" x-data
    x-on:article-created.window="$nextTick(() => $el.scrollIntoView({ behavior: 'smooth', block: 'start' }))">
    {{-- messaggio di conferma: dice a Linda dove trovare l'annuncio e cosa può fare dopo --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <h5 class="alert-heading mb-1"><i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}</h5>
            <p class="mb-2">{{ __('ui.created_text') }}</p>
            <a href="{{ route('article.mine') }}" class="alert-link">{{ __('ui.go_to_mine') }}</a>
            <span class="mx-1">{{ __('ui.or') }}</span> {{ __('ui.fill_again') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('ui.title_label') }}</label>
        <input type="text" id="title" wire:model.blur="title"
            class="form-control @error('title') is-invalid @enderror" placeholder="{{ __('ui.title_placeholder') }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">{{ __('ui.price_label') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text bg-yellow border-0 fw-bold">€</span>
            <input type="number" step="0.01" min="0" id="price" wire:model.blur="price"
                class="form-control @error('price') is-invalid @enderror" placeholder="{{ __('ui.price_placeholder') }}">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">{{ __('ui.category_label') }}</label>
        <select id="category" wire:model.blur="category"
            class="form-select @error('category') is-invalid @enderror">
            <option value="" disabled>{{ __('ui.choose_category') }}</option>
            {{-- $categories è condivisa con tutte le viste da AppServiceProvider --}}
            @foreach ($categories->sortBy('translated_name') as $cat)
                <option value="{{ $cat->id }}">{{ $cat->translated_name }}</option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- count: numero di caratteri scritti, aggiornato mentre si scrive e azzerato quando Livewire svuota il form --}}
    <div class="mb-4" x-data="{ count: $wire.description.length }"
        x-init="$wire.$watch('description', value => count = value.length)">
        <label for="description" class="form-label">{{ __('ui.description') }}</label>
        <textarea id="description" rows="6" wire:model.blur="description"
            x-on:input="count = $event.target.value.length"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="{{ __('ui.description_placeholder') }}"></textarea>
        {{-- contatore dei caratteri (Alpine.js è già incluso in Livewire); @js passa il testo tradotto ad Alpine --}}
        <div class="form-text text-end text-secondary" x-text="count + ' / 2000 ' + @js(__('ui.chars_counter'))"></div>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Foto (User Story #5): si possono scegliere più foto insieme, anche in più volte --}}
    <div class="mb-4">
        <label for="temporary_images" class="form-label d-flex justify-content-between">
            <span>{{ __('ui.photos_label') }}</span>
            <span class="text-secondary small">{{ count($images) }} / {{ \App\Livewire\CreateArticleForm::MAX_IMAGES }}</span>
        </label>

        @if (count($images) < \App\Livewire\CreateArticleForm::MAX_IMAGES)
            <input type="file" id="temporary_images" wire:model="temporary_images" multiple accept="image/*"
                wire:key="file-input-{{ $fileInputKey }}"
                class="form-control @error('temporary_images') is-invalid @enderror @if ($errors->has('temporary_images.*')) is-invalid @endif">
        @endif
        <div class="form-text text-secondary">{{ __('ui.photos_help') }}</div>

        {{-- errori: uno per il gruppo (troppe foto), uno per il singolo file (non è un'immagine, troppo pesante) --}}
        @error('temporary_images')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        @if ($errors->has('temporary_images.*'))
            <div class="invalid-feedback d-block">{{ $errors->first('temporary_images.*') }}</div>
        @endif

        {{-- mentre Livewire carica le foto sul server --}}
        <div wire:loading wire:target="temporary_images" class="small text-yellow mt-2">
            <i class="fa-solid fa-spinner fa-spin me-1"></i> {{ __('ui.photos_uploading') }}
        </div>

        {{-- anteprima: temporaryUrl() è l'indirizzo provvisorio della foto appena caricata --}}
        @if (! empty($images))
            <div class="row g-3 mt-1">
                @foreach ($images as $key => $image)
                    <div class="col-6 col-md-4" wire:key="preview-{{ $key }}-{{ $image->getFilename() }}">
                        <div class="img-preview" style="background-image: url('{{ $image->temporaryUrl() }}')">
                            @if ($key === 0)
                                <span class="badge bg-yellow text-dark img-preview-cover">
                                    <i class="fa-solid fa-star me-1"></i>{{ __('ui.cover') }}
                                </span>
                            @endif
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            @if ($key !== 0)
                                <button type="button" class="btn btn-outline-warning btn-sm rounded-pill flex-fill"
                                    wire:click="makeCover({{ $key }})" title="{{ __('ui.make_cover') }}">
                                    <i class="fa-solid fa-star"></i><span class="d-none d-lg-inline ms-1">{{ __('ui.cover') }}</span>
                                </button>
                            @endif
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill flex-fill"
                                wire:click="removeImage({{ $key }})" aria-label="{{ __('ui.remove_photo', ['n' => $key + 1]) }}">
                                <i class="fa-solid fa-trash"></i><span class="d-none d-lg-inline ms-1">{{ __('ui.remove') }}</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="text-center">
        {{-- non si può pubblicare mentre le foto si stanno ancora caricando --}}
        <button type="submit" class="btn btn-custom" wire:loading.attr="disabled" wire:target="temporary_images,store">
            <span wire:loading.remove wire:target="store"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('ui.publish') }}</span>
            <span wire:loading wire:target="store">{{ __('ui.saving') }}</span>
        </button>
    </div>
</form>
