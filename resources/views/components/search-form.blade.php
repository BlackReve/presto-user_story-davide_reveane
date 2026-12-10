@props(['size' => 'sm', 'placeholder' => 'Cerca per titolo, descrizione o categoria...'])

{{-- form di ricerca: il name dell'input deve essere "query" --}}
<form action="{{ route('article.search') }}" method="GET" role="search" {{ $attributes->merge(['class' => 'search-form']) }}>
    <div @class(['input-group', 'input-group-lg' => $size === 'lg'])>
        <input type="search" name="query" value="{{ request('query') }}" class="form-control"
            placeholder="{{ $placeholder }}" aria-label="Cerca tra gli annunci">
        <button class="btn btn-search" type="submit" aria-label="Cerca">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>
</form>
