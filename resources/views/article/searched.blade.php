<x-layout>
    <x-slot:title>Presto.it - Ricerca: {{ $query }}</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1>Risultati per "{{ $query }}"</h1>
            <p class="mb-3">
                {{ $articles->total() }} {{ $articles->total() === 1 ? 'annuncio trovato' : 'annunci trovati' }}
            </p>
            {{-- la ricerca resta scritta: Pino può correggerla subito --}}
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <x-search-form />
                </div>
            </div>
        </div>

        @if ($articles->total() > 0)
            <x-article-grid :articles="$articles" />

            <div class="d-flex justify-content-center mt-5">
                {{ $articles->links() }}
            </div>
        @else
            {{-- nessun risultato: propongo le categorie invece di lasciarlo a mani vuote --}}
            <div class="text-center py-4">
                <i class="fa-solid fa-satellite-dish fa-3x mb-3"></i>
                <p class="lead">Nessun annuncio trovato. Prova con un'altra parola o sfoglia una categoria:</p>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    @foreach ($categories as $category)
                        <a href="{{ route('article.byCategory', $category) }}" class="category-badge">
                            {{ $category->name }} <span class="opacity-75">({{ $category->articles_count }})</span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('article.index') }}" class="btn btn-custom">Vedi tutti gli annunci</a>
            </div>
        @endif
    </div>
</x-layout>
