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

    <div class="text-center">
        <button type="submit" class="btn btn-custom">
            <span wire:loading.remove wire:target="store"><i class="fa-solid fa-paper-plane me-1"></i> {{ __('ui.publish') }}</span>
            <span wire:loading wire:target="store">{{ __('ui.saving') }}</span>
        </button>
    </div>
</form>
