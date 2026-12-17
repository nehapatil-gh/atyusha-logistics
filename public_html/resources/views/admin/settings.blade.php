@extends('admin.panel')

@section('title', 'Settings')

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">Settings</h1>
        <p class="text-secondary mb-0">Change the email and password you sign in with. Enter your current password to confirm.</p>
    </header>

    <form method="POST" action="{{ route('admin.settings.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="admin-card" style="max-width: 640px">
            <div class="mb-4">
                <label class="form-label fw-semibold" for="email">Login email</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="username" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">New password</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" aria-describedby="password-help">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text" id="password-help">At least 12 characters. Leave empty to keep your current password. Changing it signs you out on other devices.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="password_confirmation">Confirm new password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <hr class="my-4">

            @include('admin.users.current-password')
        </div>

        <div class="admin-save-bar" style="max-width: 640px">
            <span class="text-secondary small">Use the new details the next time you sign in.</span>
            <button class="btn btn-admin px-4" type="submit">Update login details</button>
        </div>
    </form>
@endsection
