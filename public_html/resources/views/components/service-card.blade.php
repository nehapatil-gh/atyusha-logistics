@props(['number', 'title', 'type', 'description', 'image', 'alt', 'width', 'height', 'position' => '50% 50%'])

<article class="services-page__card" data-reveal>
    <div class="services-page__media">
        <img
            class="services-page__image"
            src="{{ asset('images/fleet/' . $image) }}"
            alt="{{ $alt }}"
            width="{{ $width }}"
            height="{{ $height }}"
            loading="lazy"
            decoding="async"
            style="object-position: {{ $position }}"
        >
        <span class="services-page__number">{{ $number }}</span>
    </div>
    <div class="services-page__body">
        <p class="services-page__type">{{ $type }}</p>
        <h3>{{ $title }}</h3>
        <p class="services-page__text">{{ $description }}</p>
        <a class="services-page__link" href="{{ route('contact') }}">
            Explore Service<span class="visually-hidden">: {{ $title }}</span>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    </div>
</article>
