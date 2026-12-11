{{-- pagina 403: es. link "rendi revisore" scaduto o modificato a mano --}}
<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.e403_page') }}</x-slot:title>

    <div class="container py-5 text-center">
        <i class="fa-solid fa-hand fa-4x mb-4"></i>
        <h1>{{ __('ui.e403_page') }}</h1>
        <p class="lead mb-4">{{ __('ui.e403_text') }}</p>
        <a href="{{ route('homepage') }}" class="btn btn-custom">{{ __('ui.back_home') }}</a>
    </div>
</x-layout>
