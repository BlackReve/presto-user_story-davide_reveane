<x-layout>
    <x-slot:title>Presto.it - {{ __('ui.register') }}</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <h1 class="text-center mb-4">{{ __('ui.register') }}</h1>

                <x-auth-reason />

                <form action="{{ route('register') }}" method="POST" class="form-box">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('ui.name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror">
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

                    <div class="mb-3">
                        {{-- il name deve essere esattamente password_confirmation --}}
                        <label for="password_confirmation" class="form-label">{{ __('ui.confirm_password') }}</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-custom">{{ __('ui.register') }}</button>
                        <p class="mt-3 mb-0 small">
                            {{ __('ui.have_account') }} <a href="{{ route('login') }}" class="text-yellow">{{ __('ui.login') }}</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
