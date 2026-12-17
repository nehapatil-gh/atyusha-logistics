@extends('admin.panel')

@section('title', 'Dashboard')

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">Website content</h1>
        <p class="text-secondary mb-0">Choose a section to edit its text. Anything you clear goes back to the original wording, so the website never shows an empty space.</p>
    </header>

    <div class="row g-3">
        @foreach ($sections as $name => $section)
            <div class="col-12 col-md-6 col-xl-4">
                <a class="admin-card d-flex flex-column h-100 text-reset text-decoration-none" href="{{ route('admin.content.edit', $name) }}">
                    <h2 class="h5 mb-1">{{ $section['title'] }}</h2>
                    <p class="text-secondary small flex-grow-1">{{ $section['description'] }}</p>
                    <p class="small mb-0">
                        {{ $section['fieldCount'] }} fields
                        @if ($section['changedCount'] > 0)
                            <span class="badge text-bg-warning ms-1">{{ $section['changedCount'] }} edited</span>
                        @endif
                    </p>
                </a>
            </div>
        @endforeach
    </div>
@endsection
