@extends('admin.layout')

@section('title', 'Choose a new password')

@section('body')
    <main class="d-flex align-items-center justify-content-center min-vh-100 p-3">
        <div class="admin-card shadow-sm w-100" style="max-width: 420px">
            <h1 class="h4 mb-3">Choose a new password</h1>

            <form method="POST" action="{{ route('admin.password.update') }}" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="username" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">New password</label>
                    <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" aria-describedby="password-help" required autofocus>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" id="password-help">At least 12 characters.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirm new password</label>
                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
                <button class="btn btn-admin w-100" type="submit">Reset password</button>
            </form>
        </div>
    </main>
@endsection
