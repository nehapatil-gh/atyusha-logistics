@extends('admin.layout')

@section('title', 'Sign in')

@section('body')
    <main class="d-flex align-items-center justify-content-center min-vh-100 p-3">
        <div class="admin-card shadow-sm w-100" style="max-width: 420px">
            <div class="text-center mb-4">
                <img src="{{ asset(\App\Models\SiteContent::text('general.logo_image')) }}" alt="" width="64" class="mb-3">
                <h1 class="h4 mb-1">Admin sign in</h1>
                <p class="text-secondary mb-0">@content('general.site_name')</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in</label>
                </div>
                <button class="btn btn-admin w-100" type="submit">Sign in</button>
            </form>

            <p class="text-center small mt-3 mb-0"><a href="{{ route('admin.password.request') }}">Forgot your password?</a></p>
        </div>
    </main>
@endsection
