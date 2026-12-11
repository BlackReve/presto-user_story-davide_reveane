<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.search_title', ['query' => $query]) }}</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1>{{ __('ui.results_for', ['query' => $query]) }}</h1>
            <p class="mb-3">{{ trans_choice('ui.results_count', $articles->total(), ['count' => $articles->total()]) }}</p>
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
                <p class="lead">{{ __('ui.no_results') }}</p>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    @foreach ($categories->sortBy('translated_name') as $category)
                        <a href="{{ route('article.byCategory', $category) }}" class="category-badge">
                            {{ $category->translated_name }} <span class="opacity-75">({{ $category->articles_count }})</span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('article.index') }}" class="btn btn-custom">{{ __('ui.see_all_articles') }}</a>
            </div>
        @endif
    </div>
</x-layout>
