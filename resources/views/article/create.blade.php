<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.insert_article') }}</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">
                <h1 class="text-center mb-4">{{ __('ui.create_title') }}</h1>

                {{-- form di creazione gestito da Livewire --}}
                <livewire:create-article-form />
            </div>
        </div>
    </div>
</x-layout>
