@props(['figure'])

@php
    $counter = \App\Models\SiteContent::counterParts($figure);
    $counterAttributes = $counter === null ? [] : array_filter([
        'data-counter' => $counter['number'],
        'data-prefix' => $counter['prefix'],
        'data-suffix' => $counter['suffix'],
    ], fn (string $value): bool => $value !== '');
    $attributeHtml = collect([$attributes->toHtml()])
        ->merge(collect($counterAttributes)->map(fn (string $value, string $name): string => $name.'="'.e($value).'"'))
        ->filter()
        ->map(fn (string $attribute): string => ' '.$attribute)
        ->implode('');
@endphp

<span{!! $attributeHtml !!}>{{ $figure }}</span>
