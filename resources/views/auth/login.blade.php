<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.login') }}</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <h1 class="text-center mb-4">{{ __('ui.login') }}</h1>

                <x-auth-reason />

                <form action="{{ route('login') }}" method="POST" class="form-box">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('ui.password') }}</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">{{ __('ui.remember_me') }}</label>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-custom">{{ __('ui.login') }}</button>
                        <p class="mt-3 mb-0 small">
                            {{ __('ui.no_account') }} <a href="{{ route('register') }}" class="text-yellow">{{ __('ui.register') }}</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
