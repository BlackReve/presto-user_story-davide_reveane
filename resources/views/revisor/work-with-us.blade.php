<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.work_with_us') }}</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 text-center mb-5">
                <h1>{{ __('ui.work_with_us') }}</h1>
                <p class="lead">{{ __('ui.wwu_subtitle') }}</p>
            </div>

            {{-- cosa fa un revisore --}}
            <div class="col-12 col-lg-10">
                <div class="row g-4 mb-5">
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-magnifying-glass fa-2x"></i>
                            <h4 class="my-3">{{ __('ui.wwu_check_title') }}</h4>
                            <p class="mb-0">{{ __('ui.wwu_check_text') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-scale-balanced fa-2x"></i>
                            <h4 class="my-3">{{ __('ui.wwu_decide_title') }}</h4>
                            <p class="mb-0">{{ __('ui.wwu_decide_text') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="step-box h-100">
                            <i class="fa-solid fa-clock fa-2x"></i>
                            <h4 class="my-3">{{ __('ui.wwu_free_title') }}</h4>
                            <p class="mb-0">{{ __('ui.wwu_free_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-10 col-lg-7">
                @auth
                    @if (Auth::user()->is_revisor)
                        {{-- è già revisore --}}
                        <div class="form-box text-center">
                            <h4 class="text-yellow">{{ __('ui.wwu_already') }}</h4>
                            <a href="{{ route('revisor.index') }}" class="btn btn-custom mt-2">{{ __('ui.wwu_go_zone') }}</a>
                        </div>
                    @else
                        {{-- form di candidatura --}}
                        <form action="{{ route('revisor.becomeRevisor') }}" method="POST" class="form-box">
                            @csrf
                            <h4 class="text-yellow mb-3">{{ __('ui.wwu_apply') }}</h4>
                            <p class="small">{{ __('ui.wwu_privacy', ['name' => Auth::user()->name, 'email' => Auth::user()->email]) }}</p>

                            <div class="mb-3">
                                <label for="motivation" class="form-label">{{ __('ui.wwu_motivation_label') }}</label>
                                <textarea name="motivation" id="motivation" rows="5"
                                    class="form-control @error('motivation') is-invalid @enderror"
                                    placeholder="{{ __('ui.wwu_motivation_placeholder') }}">{{ old('motivation') }}</textarea>
                                @error('motivation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-custom">
                                    <i class="fa-solid fa-paper-plane me-1"></i> {{ __('ui.wwu_send') }}
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    {{-- ospite: deve prima avere un account --}}
                    <div class="form-box text-center">
                        <p>{{ __('ui.wwu_need_account') }}</p>
                        <a href="{{ route('login') }}" class="btn btn-custom me-2">{{ __('ui.login') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-custom">{{ __('ui.register') }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-layout>
