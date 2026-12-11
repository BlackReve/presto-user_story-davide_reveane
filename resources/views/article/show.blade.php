<x-layout>
    <x-slot:title>Presto.it - {{ $article->title }}</x-slot:title>

    <div class="container py-5">
        {{-- percorso: da dove arrivo e come torno indietro --}}
        <p class="mb-4">
            <a href="{{ route('article.index') }}" class="text-yellow">{{ __('ui.all_articles') }}</a> /
            <a href="{{ route('article.byCategory', $article->category) }}" class="text-yellow">{{ $article->category->translated_name }}</a>
        </p>

        <div class="row g-5">
            {{-- Carosello con foto segnaposto: con la User Story #5 diventeranno le foto vere --}}
            <div class="col-12 col-lg-7">
                <div id="articleCarousel" class="carousel slide carousel-article" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @for ($i = 0; $i < 3; $i++)
                            <button type="button" data-bs-target="#articleCarousel" data-bs-slide-to="{{ $i }}"
                                @class(['active' => $i === 0])
                                aria-label="{{ __('ui.photo_n_of', ['n' => $i + 1, 'title' => $article->title]) }}"></button>
                        @endfor
                    </div>
                    <div class="carousel-inner">
                        @for ($i = 0; $i < 3; $i++)
                            <div @class(['carousel-item', 'active' => $i === 0])>
                                <img src="https://picsum.photos/seed/presto-{{ $article->id }}{{ $i ? '-' . $i : '' }}/900/600"
                                    class="d-block w-100" alt="{{ __('ui.photo_n_of', ['n' => $i + 1, 'title' => $article->title]) }}">
                            </div>
                        @endfor
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#articleCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ __('ui.previous') }}</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#articleCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ __('ui.next') }}</span>
                    </button>
                </div>
            </div>

            {{-- Informazioni dell'annuncio --}}
            <div class="col-12 col-lg-5">
                <a href="{{ route('article.byCategory', $article->category) }}" class="category-badge small">
                    {{ $article->category->translated_name }}
                </a>
                <h1 class="mt-3">{{ $article->title }}</h1>
                <p class="price display-6 mb-3">€ {{ number_format($article->price, 2, ',', '.') }}</p>

                <div class="form-box mb-3">
                    <h5 class="text-yellow">{{ __('ui.description') }}</h5>
                    <p class="description text-white mb-0">{{ $article->description }}</p>
                </div>

                <ul class="list-unstyled small">
                    <li class="mb-1"><i class="fa-solid fa-user-astronaut me-2"></i>{{ __('ui.sold_by') }} <strong>{{ $article->user->name }}</strong></li>
                    <li><i class="fa-regular fa-clock me-2"></i>{{ __('ui.published', ['ago' => $article->created_at->diffForHumans(), 'date' => $article->created_at->format('d/m/Y')]) }}</li>
                </ul>

                {{-- annuncio non ancora pubblico: lo vedono solo l'autore e i revisori --}}
                @if (is_null($article->is_accepted))
                    <div class="alert alert-warning small">
                        <i class="fa-solid fa-hourglass-half me-1"></i> {{ __('ui.pending_alert') }}
                    </div>
                @elseif (! $article->is_accepted)
                    <div class="alert alert-danger small">
                        <i class="fa-solid fa-xmark me-1"></i> {{ __('ui.rejected_alert') }}
                    </div>
                @endif

                {{-- se l'annuncio è mio, posso gestirlo da "I miei annunci" --}}
                @if (Auth::id() === $article->user_id)
                    <div class="alert alert-yellow small mb-0">
                        <i class="fa-solid fa-circle-info me-1"></i> {{ __('ui.own_article') }}
                        <a href="{{ route('article.mine') }}" class="text-yellow fw-bold">{{ __('ui.manage_from_mine') }}</a>.
                    </div>
                @endif
            </div>
        </div>

        {{-- Altri annunci della stessa categoria: per continuare a cercare un buon affare --}}
        @if ($related->isNotEmpty())
            <section class="mt-5">
                <h2 class="mb-4">{{ __('ui.other_in_category', ['category' => $article->category->translated_name]) }}</h2>
                <x-article-grid :articles="$related" />
            </section>
        @endif
    </div>
</x-layout>
