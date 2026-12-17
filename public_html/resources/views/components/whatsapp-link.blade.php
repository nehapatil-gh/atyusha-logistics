@props(['variant' => 'floating'])

@php
    $whatsappUrl = 'https://wa.me/'.config('services.whatsapp.number').'?'.http_build_query(['text' => config('services.whatsapp.message')], '', '&', PHP_QUERY_RFC3986);
@endphp

@if ($variant === 'floating')
    <a {{ $attributes->merge(['class' => 'whatsapp-float']) }} href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with Atyusha Logistics on WhatsApp">
        <svg class="whatsapp-float__icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
            <path fill="currentColor" d="M16.04 3C8.86 3 3.03 8.82 3.03 16c0 2.3.6 4.53 1.74 6.5L3 29l6.68-1.75A12.95 12.95 0 0 0 16.04 29C23.2 29 29 23.18 29 16S23.2 3 16.04 3Zm0 23.8c-1.98 0-3.92-.53-5.62-1.54l-.4-.24-3.96 1.04 1.06-3.86-.26-.4A10.76 10.76 0 0 1 5.2 16c0-5.97 4.86-10.83 10.84-10.83 5.96 0 10.8 4.86 10.8 10.83 0 5.97-4.84 10.8-10.8 10.8Zm5.94-8.1c-.33-.16-1.94-.96-2.24-1.07-.3-.11-.52-.16-.74.17-.22.33-.85 1.06-1.04 1.28-.19.22-.38.25-.71.08-.33-.16-1.38-.51-2.63-1.62-.97-.87-1.63-1.94-1.82-2.27-.19-.33-.02-.5.14-.67.15-.15.33-.38.49-.57.16-.19.22-.33.33-.55.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.27-.64-.54-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.33-1.14 1.11-1.14 2.71 0 1.6 1.17 3.15 1.33 3.37.16.22 2.3 3.5 5.56 4.91.78.34 1.39.54 1.86.69.78.25 1.49.21 2.05.13.63-.09 1.94-.79 2.21-1.56.27-.77.27-1.43.19-1.56-.08-.14-.3-.22-.63-.38Z" />
        </svg>
        <span class="whatsapp-float__label">@content('contact.whatsapp_label')</span>
    </a>
@else
    <a {{ $attributes }} href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.3-4A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
            <path d="M9 8.5c.3-.5.6-.5.9-.5.2 0 .4 0 .5.4l.7 1.7c.1.2.1.4-.1.6l-.6.7c.7 1.3 1.7 2.2 3 2.8l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.3.6-.1.6-.6 1.1-1.2 1.3-.7.2-1.6 0-2.6-.4-1.5-.7-3-2-4-3.5-.7-1.1-1-2-.7-2.8.2-.4.5-.7.9-.9Z" fill="currentColor" />
        </svg>
        <span>WhatsApp</span>
    </a>
@endif
