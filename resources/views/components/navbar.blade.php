<nav id="navbar" class="navbar navbar-expand-lg bg-black-custom fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('homepage') }}">
            <img src="{{ asset('media/logo-y.png') }}" alt="logo Presto" class="logo">
            <span class="font-title text-yellow fs-5">Presto.it</span>
        </a>

        {{-- su mobile la spada laser apre il menu, come nel progetto HTML --}}
        <img src="{{ asset('media/sl-yellow.png') }}" class="lightsaber d-lg-none" alt="{{ __('ui.open_menu') }}"
            data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent"
            aria-expanded="false" aria-label="{{ __('ui.open_menu') }}">

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage') }}">{{ __('ui.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('article.index') }}">{{ __('ui.all_articles') }}</a>
                </li>
                {{-- dropdown con tutte le categorie, in ordine alfabetico nella lingua scelta --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">{{ __('ui.categories_menu') }}</a>
                    <ul class="dropdown-menu">
                        @foreach ($categories->sortBy('translated_name') as $category)
                            <li>
                                <a class="dropdown-item" href="{{ route('article.byCategory', $category) }}">
                                    {{ $category->translated_name }}
                                </a>
                            </li>
                            {{-- divisore tra una categoria e l'altra, tranne dopo l'ultima --}}
                            @if (!$loop->last)
                                <li><hr class="dropdown-divider border-secondary"></li>
                            @endif
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('article.create') }}">{{ __('ui.insert_article') }}</a>
                </li>
            </ul>

            {{-- ricerca full-text: disponibile da ogni pagina --}}
            <x-search-form class="me-lg-3 mb-2 mb-lg-0 navbar-search" :placeholder="__('ui.search_short')" />

            <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center">
                @auth
                    {{-- solo i revisori vedono la loro zona, con il numero di annunci da revisionare --}}
                    @if (Auth::user()->is_revisor)
                        <li class="nav-item">
                            <a class="nav-link position-relative me-lg-3" href="{{ route('revisor.index') }}">
                                <i class="fa-solid fa-clipboard-check me-1"></i> {{ __('ui.revisor_zone') }}
                                @if (\App\Models\Article::toBeRevisedCount() > 0)
                                    <span class="badge rounded-pill bg-danger ms-1">
                                        {{ \App\Models\Article::toBeRevisedCount() }}
                                        <span class="visually-hidden">{{ __('ui.to_be_revised') }}</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endif

                    {{-- utente loggato: dropdown con il suo nome --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fa-solid fa-user-astronaut me-1"></i> {{ __('ui.hello', ['name' => Auth::user()->name]) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('article.create') }}">
                                    <i class="fa-solid fa-plus me-1"></i> {{ __('ui.insert_article') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('article.mine') }}">
                                    <i class="fa-solid fa-list me-1"></i> {{ __('ui.my_articles') }}
                                </a>
                            </li>
                            @unless (Auth::user()->is_revisor)
                                <li>
                                    <a class="dropdown-item" href="{{ route('revisor.workWithUs') }}">
                                        <i class="fa-solid fa-briefcase me-1"></i> {{ __('ui.work_with_us') }}
                                    </a>
                                </li>
                            @endunless
                            <li><hr class="dropdown-divider border-warning"></li>
                            <li>
                                {{-- il logout di Fortify vuole una richiesta POST --}}
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fa-solid fa-right-from-bracket me-1"></i> {{ __('ui.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    {{-- utente ospite: link a login e registrazione --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('ui.login') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">{{ __('ui.register') }}</a>
                    </li>
                @endauth

                {{-- bandiere per cambiare lingua (User Story #4) --}}
                <li class="nav-item d-flex gap-2 ms-lg-3 mt-2 mt-lg-0" role="group" aria-label="{{ __('ui.language') }}">
                    @foreach (array_keys(config('app.available_locales')) as $lang)
                        <x-_locale :lang="$lang" />
                    @endforeach
                </li>
            </ul>
        </div>
    </div>
</nav>
