<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.my_articles') }}</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                    <h1 class="mb-0">{{ __('ui.my_articles') }}</h1>
                    <a href="{{ route('article.create') }}" class="btn btn-custom">
                        <i class="fa-solid fa-plus me-1"></i> {{ __('ui.new_article') }}
                    </a>
                </div>

                {{-- lista con eliminazione gestita da Livewire --}}
                <livewire:user-articles />
            </div>
        </div>
    </div>
</x-layout>
