<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.revisor_zone') }}</x-slot:title>

    <div class="container py-5">
        <h1 class="text-center mb-4">{{ __('ui.revisor_zone') }}</h1>

        {{-- il lavoro del revisore a colpo d'occhio --}}
        <div class="row g-3 mb-4 text-center">
            <div class="col-4">
                <div class="stat-box">
                    <p class="stat-number mb-0">{{ $stats['queue'] }}</p>
                    <p class="small mb-0">{{ __('ui.stat_queue') }}</p>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-box">
                    <p class="stat-number mb-0">{{ $stats['today'] }}</p>
                    <p class="small mb-0">{{ __('ui.stat_today') }}</p>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-box">
                    <p class="stat-number mb-0">{{ $stats['total'] }}</p>
                    <p class="small mb-0">{{ __('ui.stat_total') }}</p>
                </div>
            </div>
        </div>

        {{-- EXTRA: annulla l'ultima operazione --}}
        @if ($last_revised && $last_revised->revisor_id === Auth::id())
            <div class="alert alert-yellow d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>{{ __($last_revised->is_accepted ? 'ui.last_operation_accepted' : 'ui.last_operation_rejected', ['title' => $last_revised->title]) }}</span>
                <form action="{{ route('revisor.undo') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-custom btn-sm">
                        <i class="fa-solid fa-rotate-left me-1"></i> {{ __('ui.undo') }}
                    </button>
                </form>
            </div>
        @endif

        @if ($article_to_check)
            <div class="row g-4">
                {{-- 6 foto segnaposto: con la User Story #5 diventeranno le foto vere --}}
                <div class="col-12 col-lg-6 order-2 order-lg-1">
                    <div class="row g-2">
                        @for ($i = 0; $i < 6; $i++)
                            <div class="col-4">
                                <img src="https://picsum.photos/seed/presto-{{ $article_to_check->id }}-{{ $i }}/300/300"
                                    class="img-fluid rounded revisor-img" alt="{{ __('ui.photo_n_of', ['n' => $i + 1, 'title' => $article_to_check->title]) }}">
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- su telefono i dettagli e i bottoni vengono prima delle foto: il revisore non deve scorrere ogni volta --}}
{{-- dettagli dell'annuncio --}}
                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <div class="form-box h-100 d-flex flex-column">
                        <span class="category-badge small align-self-start">{{ $article_to_check->category->translated_name }}</span>
                        <h2 class="mt-3 text-white">{{ $article_to_check->title }}</h2>
                        <p class="price mb-2">€ {{ number_format($article_to_check->price, 2, ',', '.') }}</p>
                        <p class="description text-white">{{ $article_to_check->description }}</p>
                        <p class="small text-secondary">
                            {{ __('ui.inserted_by', ['name' => $article_to_check->user->name, 'date' => $article_to_check->created_at->format('d/m/Y H:i'), 'ago' => $article_to_check->created_at->diffForHumans()]) }}
                        </p>

                        {{-- accetta / rifiuta: rotte PATCH --}}
                        <div class="d-flex gap-3 mt-auto">
                            <form action="{{ route('revisor.reject', $article_to_check) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold">
                                    <i class="fa-solid fa-xmark me-1"></i> {{ __('ui.reject') }}
                                </button>
                            </form>
                            <form action="{{ route('revisor.accept', $article_to_check) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold">
                                    <i class="fa-solid fa-check me-1"></i> {{ __('ui.accept') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- nessun annuncio in coda --}}
            <div class="text-center py-5">
                <i class="fa-solid fa-mug-hot fa-3x mb-3"></i>
                <h2>{{ __('ui.nothing_to_review') }}</h2>
                <p>{{ __('ui.queue_done') }}</p>
                <a href="{{ route('homepage') }}" class="btn btn-custom">{{ __('ui.back_home') }}</a>
            </div>
        @endif
    </div>
</x-layout>
