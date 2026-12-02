@props(['image', 'imageAlt'])

<article class="fleet-page__card">
    <div class="fleet-page__card-image">
        <img src="{{ asset('images/fleet/' . $image) }}" alt="{{ $imageAlt }}" loading="lazy" decoding="async">
    </div>
</article>
