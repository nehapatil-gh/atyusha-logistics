@props(['name', 'logo' => null])

<article class="clients-page__card{{ $logo ? '' : ' clients-page__card--fallback' }}">
    <span class="clients-page__card-rule" aria-hidden="true"></span>
    @if ($logo)
        <div class="clients-page__logo-frame">
            <img
                class="clients-page__logo"
                src="{{ asset('images/clients/' . $logo) }}"
                alt="{{ $name }} company logo"
                loading="lazy"
                decoding="async"
            >
        </div>
        <h3>{{ $name }}</h3>
    @else
        <h3>{{ $name }}</h3>
    @endif
</article>
