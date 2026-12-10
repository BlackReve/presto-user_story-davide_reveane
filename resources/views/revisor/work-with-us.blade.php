<x-layout>
    <x-slot:title>Presto.it - Lavora con noi</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 text-center mb-5">
                <h1>Lavora con noi</h1>
                <p class="lead">Diventa revisore di Presto.it: un'entrata extra, quando vuoi e da dove vuoi.</p>
            </div>

            {{-- cosa fa un revisore --}}
            <div class="col-12 col-lg-10">
                <div class="row g-4 mb-5">
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-magnifying-glass fa-2x"></i>
                            <h4 class="my-3">Controlli</h4>
                            <p class="mb-0">Guardi i nuovi annunci uno alla volta, dal più vecchio.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-scale-balanced fa-2x"></i>
                            <h4 class="my-3">Decidi</h4>
                            <p class="mb-0">Accetti quelli corretti e rifiuti quelli che non rispettano le regole.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-clock fa-2x"></i>
                            <h4 class="my-3">In libertà</h4>
                            <p class="mb-0">Nessun orario: lavori quando hai tempo e vedi quanti annunci hai revisionato.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-10 col-lg-7">
                @auth
                    @if (Auth::user()->is_revisor)
                        {{-- è già revisore --}}
                        <div class="form-box text-center">
                            <h4 class="text-yellow">Fai già parte del team!</h4>
                            <a href="{{ route('revisor.index') }}" class="btn btn-custom mt-2">Vai alla zona revisore</a>
                        </div>
                    @else
                        {{-- form di candidatura --}}
                        <form action="{{ route('revisor.becomeRevisor') }}" method="POST" class="form-box">
                            @csrf
                            <h4 class="text-yellow mb-3">Candidati</h4>
                            <p class="small">Invieremo al team il tuo nome ({{ Auth::user()->name }}) e la tua email
                                ({{ Auth::user()->email }}) insieme al tuo messaggio.</p>

                            <div class="mb-3">
                                <label for="motivation" class="form-label">Perché vuoi diventare revisore?</label>
                                <textarea name="motivation" id="motivation" rows="5"
                                    class="form-control @error('motivation') is-invalid @enderror"
                                    placeholder="Raccontaci qualcosa di te: esperienza, quanto tempo hai a disposizione...">{{ old('motivation') }}</textarea>
                                @error('motivation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-custom">
                                    <i class="fa-solid fa-paper-plane me-1"></i> Invia candidatura
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    {{-- ospite: deve prima avere un account --}}
                    <div class="form-box text-center">
                        <p>Per candidarti devi avere un account.</p>
                        <a href="{{ route('login') }}" class="btn btn-custom me-2">Accedi</a>
                        <a href="{{ route('register') }}" class="btn btn-custom">Registrati</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-layout>
