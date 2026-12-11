{{-- pagina 404: es. un annuncio già venduto ed eliminato dal venditore --}}
<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.e404_page') }}</x-slot:title>

    <div class="container py-5 text-center">
        <i class="fa-solid fa-jedi fa-4x mb-4"></i>
        <h1>{{ __('ui.e404_title') }}</h1>
        <p class="lead mb-4">{{ __('ui.e404_text') }}</p>
        <a href="{{ route('article.index') }}" class="btn btn-custom">
            <i class="fa-solid fa-magnifying-glass me-1"></i> {{ __('ui.e404_button') }}
        </a>
    </div>
</x-layout>
