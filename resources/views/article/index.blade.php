<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.all_articles') }}</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1>{{ __('ui.all_articles') }}</h1>
            {{-- total() è il numero di annunci in tutte le pagine; trans_choice sceglie singolare/plurale --}}
            <p class="mb-0">{{ trans_choice('ui.articles_sorted', $articles->total(), ['count' => $articles->total()]) }}</p>
        </div>

        <x-article-grid :articles="$articles" />

        {{-- link alle altre pagine (stile Bootstrap impostato in AppServiceProvider) --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
