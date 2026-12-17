@extends('admin.panel')

@section('title', $admin->exists ? 'Edit admin' : 'Add admin')

@section('content')
    <header class="mb-4">
        <a class="small text-secondary text-decoration-none" href="{{ route('admin.users.index') }}">&larr; Admin users</a>
        <h1 class="h3 mt-2 mb-1">{{ $admin->exists ? 'Edit '.$admin->email : 'Add admin' }}</h1>
        <p class="text-secondary mb-0">{{ $admin->exists ? 'Setting a new password signs this admin out on every device.' : 'The new admin can sign in straight away with this email and password.' }}</p>
    </header>

    <form method="POST" action="{{ $admin->exists ? route('admin.users.update', $admin) : route('admin.users.store') }}" novalidate>
        @csrf
        @if ($admin->exists)
            @method('PUT')
        @endif

        <div class="admin-card" style="max-width: 640px">
            <div class="mb-4">
                <label class="form-label fw-semibold" for="name">Name</label>
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" value="{{ old('name', $admin->name) }}" maxlength="255" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="email">Login email</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $admin->email) }}" autocomplete="off" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">{{ $admin->exists ? 'New password' : 'Password' }}</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" aria-describedby="password-help" @if (! $admin->exists) required @endif>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text" id="password-help">At least 12 characters.@if ($admin->exists) Leave empty to keep the current password.@endif</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="password_confirmation">Confirm password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <hr class="my-4">

            @include('admin.users.current-password')
        </div>

        <div class="admin-save-bar" style="max-width: 640px">
            <span class="text-secondary small">Passwords are stored as secure hashes.</span>
            <button class="btn btn-admin px-4" type="submit">{{ $admin->exists ? 'Save changes' : 'Create admin' }}</button>
        </div>
    </form>

    @if ($admin->exists)
        <form class="admin-card mt-4 border-danger-subtle" style="max-width: 640px" method="POST" action="{{ route('admin.users.destroy', $admin) }}" novalidate>
            @csrf
            @method('DELETE')
            <h2 class="h5 text-danger">Delete this admin</h2>
            <p class="text-secondary small">{{ $admin->email }} will no longer be able to sign in. The last remaining admin cannot be deleted.</p>
            <label class="form-label fw-semibold" for="delete_current_password">Your current password</label>
            <div class="d-flex flex-wrap gap-2">
                <input class="form-control w-auto flex-grow-1" id="delete_current_password" name="current_password" type="password" autocomplete="current-password" required>
                <button class="btn btn-outline-danger" type="submit">Delete admin</button>
            </div>
        </form>
    @endif
@endsection
