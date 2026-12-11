@props(['lang'])

{{-- bandiera per cambiare lingua: cliccandola parte una POST alla rotta setLocale --}}
@php($locale = config("app.available_locales.$lang"))

<form action="{{ route('setLocale', $lang) }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" @class(['btn btn-flag p-0', 'active' => app()->getLocale() === $lang])
        title="{{ $locale['name'] }}" aria-label="{{ $locale['name'] }}"
        @if (app()->getLocale() === $lang) aria-current="true" @endif>
        <img src="{{ asset('vendor/blade-flags/country-' . $locale['flag'] . '.svg') }}" alt="{{ $locale['name'] }}"
            width="28" height="20">
    </button>
</form>
