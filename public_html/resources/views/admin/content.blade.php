@extends('admin.panel')

@section('title', $section['title'])

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">{{ $section['title'] }}</h1>
        <p class="text-secondary mb-0">{{ $section['description'] }} Clear a field to restore its original wording.</p>
    </header>

    <form method="POST" action="{{ route('admin.content.update', $sectionName) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-card">
            @foreach ($section['fields'] as $name => $field)
                @php
                    $key = $sectionName.'.'.$name;
                    $type = $field['type'] ?? 'text';
                    $inputId = 'content-'.$name;
                    $isEdited = filled(\App\Models\SiteContent::savedValues()[$key] ?? null);
                @endphp

                <div class="@if (! $loop->last) mb-4 @endif">
                    <label class="form-label fw-semibold" for="{{ $inputId }}">
                        {{ $field['label'] }}
                        @if ($isEdited)
                            <span class="badge text-bg-warning fw-normal ms-1">Edited</span>
                        @endif
                    </label>

                    @if ($type === 'image')
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <img src="{{ asset(\App\Models\SiteContent::text($key)) }}" alt="Current {{ strtolower($field['label']) }}" class="border rounded p-2 bg-light" style="max-height: 80px; max-width: 160px">
                            <div class="flex-grow-1">
                                <input class="form-control @error('content.'.$name) is-invalid @enderror" id="{{ $inputId }}" name="content[{{ $name }}]" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="{{ $inputId }}-help">
                                @error('content.'.$name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text" id="{{ $inputId }}-help">PNG, JPG or WebP, up to 2 MB. Leave empty to keep the current image.</div>
                                @if ($isEdited)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" id="{{ $inputId }}-reset" name="reset[{{ $name }}]" type="checkbox" value="1">
                                        <label class="form-check-label" for="{{ $inputId }}-reset">Use the original image again</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        @php($value = old('content.'.$name, \App\Models\SiteContent::text($key)))
                        @if ($type === 'textarea')
                            <textarea class="form-control @error('content.'.$name) is-invalid @enderror" id="{{ $inputId }}" name="content[{{ $name }}]" rows="3" maxlength="5000" aria-describedby="{{ $inputId }}-help">{{ $value }}</textarea>
                        @else
                            <input class="form-control @error('content.'.$name) is-invalid @enderror" id="{{ $inputId }}" name="content[{{ $name }}]" type="{{ $type }}" value="{{ $value }}" maxlength="{{ $type === 'email' ? 254 : 255 }}" aria-describedby="{{ $inputId }}-help">
                        @endif
                        @error('content.'.$name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" id="{{ $inputId }}-help">Original: {{ $field['default'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="admin-save-bar">
            <span class="text-secondary small">Changes appear on the website as soon as you save.</span>
            <button class="btn btn-admin px-4" type="submit">Save changes</button>
        </div>
    </form>
@endsection
