{{-- card di un annuncio: usata in homepage, indice, categoria e dettaglio --}}
<div class="card card-article h-100">
    <a href="{{ route('article.show', $article) }}">
        {{-- se l'annuncio ha foto mostro la prima (ritagliata 900x600), altrimenti un segnaposto --}}
        <img src="{{ $article->images->isNotEmpty() ? $article->images->first()->getUrl(900, 600) : 'https://picsum.photos/seed/presto-' . $article->id . '/900/600' }}"
            class="card-img-top"
            alt="{{ __('ui.photo_of', ['title' => $article->title]) }}" loading="lazy">
    </a>
    <div class="card-body d-flex flex-column">
        <a href="{{ route('article.byCategory', $article->category) }}" class="category-badge small align-self-start mb-2">
            {{ $article->category->translated_name }}
        </a>
        <h5 class="card-title text-white">{{ $article->title }}</h5>
        <p class="price mb-1">€ {{ number_format($article->price, 2, ',', '.') }}</p>
        {{-- da quanto è online: un annuncio appena pubblicato è un affare da prendere al volo --}}
        <p class="small text-secondary mb-3">
            <i class="fa-regular fa-clock me-1"></i>{{ $article->created_at->diffForHumans() }}
        </p>
        <a href="{{ route('article.show', $article) }}" class="btn btn-custom btn-sm mt-auto">
            {{ __('ui.see_article') }}
        </a>
    </div>
</div>
