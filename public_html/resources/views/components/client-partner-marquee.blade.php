@props(['direction' => 'left-to-right', 'variant' => null])

@php
    $partners = [
        ['name' => 'Britannia Industries Ltd.', 'logo' => 'britannia.png'],
        ['name' => 'ITC Ltd.', 'logo' => 'itc.webp'],
        ['name' => 'Whirlpool of India', 'logo' => 'whirlpool.svg'],
        ['name' => 'LG Electronics', 'logo' => 'lg.svg'],
        ['name' => 'Minds Corp. Ltd.', 'logo' => null],
        ['name' => 'Atharva Metal Pvt. Ltd.', 'logo' => null],
    ];
@endphp

<div class="client-partner-marquee{{ $variant === 'homepage' ? ' client-partner-marquee--homepage' : '' }}{{ $direction === 'right-to-left' ? ' client-partner-marquee--right-to-left' : '' }}" role="region" aria-label="Our Trusted Partners">
    <div class="client-partner-marquee__viewport">
        <div class="client-partner-marquee__track">
            @foreach ([false, true] as $isDuplicate)
                <ul class="client-partner-marquee__group" @if ($isDuplicate) aria-hidden="true" @else aria-label="Partner logos" @endif>
                    @foreach ($partners as $partner)
                        <li class="client-partner-marquee__item">
                            @if ($partner['logo'])
                                <img
                                    class="client-partner-marquee__logo"
                                    src="{{ asset('images/clients/' . $partner['logo']) }}"
                                    alt="{{ $partner['name'] }}"
                                    loading="eager"
                                    decoding="async"
                                >
                            @else
                                <span class="client-partner-marquee__name" aria-label="{{ $partner['name'] }}">{{ $partner['name'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</div>