{{-- pagina 403: es. link "rendi revisore" scaduto o modificato a mano --}}
<x-layout>
    <x-slot:title>Presto.it - Accesso negato</x-slot:title>

    <div class="container py-5 text-center">
        <i class="fa-solid fa-hand fa-4x mb-4"></i>
        <h1>Accesso negato</h1>
        <p class="lead mb-4">Il link che hai usato non è valido oppure è scaduto.</p>
        <a href="{{ route('homepage') }}" class="btn btn-custom">Torna alla home</a>
    </div>
</x-layout>
