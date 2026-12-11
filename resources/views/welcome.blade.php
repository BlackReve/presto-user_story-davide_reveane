<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.home') }}</x-slot:title>

    {{-- Header --}}
    <header class="container-fluid">
        <div class="row header align-items-center">
            <div class="col-12 text-center">
                <h1 class="text-yellow display-1">Presto.it</h1>
                <p class="lead text-white mb-4">{{ __('ui.hero_subtitle') }}</p>

                {{-- ricerca in primo piano: chi arriva per comprare cerca subito quello che gli interessa --}}
                <div class="row justify-content-center mb-4">
                    <div class="col-11 col-md-8 col-lg-6">
                        <x-search-form size="lg" />
                    </div>
                </div>

                {{-- bottone "inserisci annuncio" richiesto dalla User Story #1 --}}
                <a href="{{ route('article.create') }}" class="btn btn-custom btn-lg">
                    <i class="fa-solid fa-plus me-2"></i>{{ __('ui.insert_article') }}
                </a>
            </div>
        </div>
    </header>

    {{-- Come funziona: i 3 passi per vendere (box gialli ripresi dal progetto HTML) --}}
    <section class="container positioned">
        <div class="row justify-content-center g-4">
            <div class="col-12 col-md-4">
                <div class="step-box h-100">
                    <i class="fa-solid fa-user-plus fa-3x"></i>
                    <h3 class="my-3">{{ __('ui.step1_title') }}</h3>
                    <p class="mb-0">{{ __('ui.step1_text') }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="step-box h-100">
                    <i class="fa-solid fa-pen-to-square fa-3x"></i>
                    <h3 class="my-3">{{ __('ui.step2_title') }}</h3>
                    <p class="mb-0">{{ __('ui.step2_text') }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="step-box h-100">
                    <i class="fa-solid fa-box-open fa-3x"></i>
                    <h3 class="my-3">{{ __('ui.step3_title') }}</h3>
                    <p class="mb-0">{{ __('ui.step3_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ultimi annunci: i 6 più recenti --}}
    <section class="container my-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-2">
            <h2 class="mb-0">{{ __('ui.latest_articles') }}</h2>
            <a href="{{ route('article.index') }}" class="btn btn-custom btn-sm">
                {{ __('ui.see_all_articles') }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <x-article-grid :articles="$articles" :empty="__('ui.no_articles_first')" />
    </section>

    {{-- Categorie (condivise da AppServiceProvider): cliccando vedo gli annunci di quella categoria --}}
    <section class="container my-5">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="mb-4">{{ __('ui.browse_by_category') }}</h2>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach ($categories->sortBy('translated_name') as $category)
                        <a href="{{ route('article.byCategory', $category) }}" class="category-badge">
                            {{ $category->translated_name }} <span class="opacity-75">({{ $category->articles_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>
