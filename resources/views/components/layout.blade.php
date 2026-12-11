<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Presto.it' }}</title>
    <link rel="icon" href="{{ asset('media/logo-y.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    <x-navbar />

    {{-- contenuto della pagina --}}
    <main class="main-content">
        {{-- messaggi dopo un redirect (es. revisore, lavora con noi, middleware) --}}
        @if (session('message') || session('errorMessage'))
            <div class="container pt-4">
                @if (session('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-1"></i> {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('ui.close') }}"></button>
                    </div>
                @endif
                @if (session('errorMessage'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('errorMessage') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('ui.close') }}"></button>
                    </div>
                @endif
            </div>
        @endif

        {{ $slot }}
    </main>

    <x-footer />

    @livewireScripts
</body>

</html>
