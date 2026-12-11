<div class="form-box">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif

    @forelse ($articles as $article)
        {{-- wire:key aiuta Livewire a capire quale riga è stata rimossa --}}
        <div class="my-article py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2"
            wire:key="article-{{ $article->id }}">
            <div>
                <h5 class="mb-1">
                    <a href="{{ route('article.show', $article) }}" class="text-white">{{ $article->title }}</a>
                </h5>
                <span class="category-badge small me-2">{{ $article->category->translated_name }}</span>
                <span class="fw-bold">€ {{ number_format($article->price, 2, ',', '.') }}</span>
                <p class="small text-secondary mb-0 mt-1">{{ __('ui.inserted_on', ['date' => $article->created_at->format('d/m/Y')]) }}</p>

                {{-- stato della revisione: così l'utente sa perché l'annuncio (non) si vede --}}
                @if (is_null($article->is_accepted))
                    <span class="badge text-bg-warning mt-2"><i class="fa-solid fa-hourglass-half me-1"></i> {{ __('ui.status_pending') }}</span>
                @elseif ($article->is_accepted)
                    <span class="badge text-bg-success mt-2"><i class="fa-solid fa-check me-1"></i> {{ __('ui.status_accepted') }}</span>
                @else
                    <span class="badge text-bg-danger mt-2"><i class="fa-solid fa-xmark me-1"></i> {{ __('ui.status_rejected') }}</span>
                @endif
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill"
                wire:click="destroy({{ $article->id }})"
                wire:confirm="{{ __('ui.delete_confirm', ['title' => $article->title]) }}">
                <i class="fa-solid fa-trash me-1"></i> {{ __('ui.sold_delete') }}
            </button>
        </div>
    @empty
        <div class="text-center py-4">
            <p class="mb-3">{{ __('ui.no_articles_mine') }}</p>
            <a href="{{ route('article.create') }}" class="btn btn-custom">
                <i class="fa-solid fa-plus me-1"></i> {{ __('ui.insert_first') }}
            </a>
        </div>
    @endforelse
</div>
