<x-layout>
    <x-slot:title>Presto.it - {{ $category->translated_name }}</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <p class="mb-1"><a href="{{ route('article.index') }}" class="text-yellow">{{ __('ui.all_articles') }}</a> / {{ __('ui.category_word') }}</p>
            <h1>{{ $category->translated_name }}</h1>
            <p class="mb-0">{{ trans_choice('ui.articles_sorted', $articles->total(), ['count' => $articles->total()]) }}</p>
        </div>

        <x-article-grid :articles="$articles" :empty="__('ui.no_articles_in_category')" />

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
