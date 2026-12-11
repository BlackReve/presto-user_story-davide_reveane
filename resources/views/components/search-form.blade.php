@props(['size' => 'sm', 'placeholder' => null])

{{-- form di ricerca: il name dell'input deve essere "query" --}}
<form action="{{ route('article.search') }}" method="GET" role="search" {{ $attributes->merge(['class' => 'search-form']) }}>
    <div @class(['input-group', 'input-group-lg' => $size === 'lg'])>
        <input type="search" name="query" value="{{ request('query') }}" class="form-control"
            placeholder="{{ $placeholder ?? __('ui.search_placeholder') }}" aria-label="{{ __('ui.search_aria') }}">
        <button class="btn btn-search" type="submit" aria-label="{{ __('ui.search_aria') }}">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>
</form>
