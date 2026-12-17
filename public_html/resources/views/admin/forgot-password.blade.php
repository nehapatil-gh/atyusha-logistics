@extends('admin.layout')

@section('title', 'Forgot password')

@section('body')
    <main class="d-flex align-items-center justify-content-center min-vh-100 p-3">
        <div class="admin-card shadow-sm w-100" style="max-width: 420px">
            <h1 class="h4 mb-1">Forgot your password?</h1>
            <p class="text-secondary">Enter your admin email and we will send you a link to choose a new password.</p>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}" novalidate>
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-admin w-100" type="submit">Email reset link</button>
            </form>

            <p class="text-center small mt-3 mb-0"><a href="{{ route('admin.login') }}">Back to sign in</a></p>
        </div>
    </main>
@endsection
