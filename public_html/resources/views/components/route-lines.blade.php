@php
    $routePaths = [
        'M-40 318C210 262 372 366 604 258S986 118 1240 176',
        'M-40 116C196 160 384 36 626 108S1006 300 1240 238',
        'M-40 214C262 196 430 300 704 326S1046 362 1240 330',
    ];
    $routeNodes = [[604, 258], [626, 108], [986, 118], [704, 326]];
@endphp

<svg {{ $attributes->merge(['class' => 'route-lines']) }} viewBox="0 0 1200 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    @foreach ($routePaths as $routePath)
        <path class="route-lines__track" d="{{ $routePath }}" pathLength="1000" />
        <path class="route-lines__pulse" d="{{ $routePath }}" pathLength="1000" style="--route-delay: {{ $loop->index * -2.6 }}s" />
    @endforeach

    @foreach ($routeNodes as [$nodeX, $nodeY])
        <circle class="route-lines__ring" cx="{{ $nodeX }}" cy="{{ $nodeY }}" r="5" style="--route-delay: {{ $loop->index * -0.8 }}s" />
        <circle class="route-lines__node" cx="{{ $nodeX }}" cy="{{ $nodeY }}" r="4" />
    @endforeach
</svg>
