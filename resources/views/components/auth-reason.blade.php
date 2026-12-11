{{-- se l'utente è arrivato qui da una pagina degli annunci riservata, spiego perché deve accedere --}}
@if (str_contains(session('url.intended', ''), '/annunci'))
    <div class="alert alert-yellow text-center">
        <i class="fa-solid fa-circle-info me-1"></i> {{ __('ui.auth_reason') }}
    </div>
@endif
