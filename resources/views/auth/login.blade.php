@extends('layouts.app')

@section('content')
<div class="auth-page">
    <h2 class="auth-title">Logowanie</h2>

    <form action="{{ route('login.authenticate') }}" method="POST" class="auth-form" novalidate>
        @csrf
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror @error('credentials') is-invalid @enderror" value="{{ old('email') }}" placeholder="np. jan.kowalski@email.com" required>
            <div class="error-text">@error('email'){{ $message }}@enderror</div>
        </div>

        <div class="form-group">
            <label>Hasło:</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror @error('credentials') is-invalid @enderror" placeholder="••••••••" required>
            <div class="error-text">@error('password'){{ $message }}@enderror</div>
        </div>

        <div class="error-text auth-form-error">@error('credentials'){{ $message }}@enderror</div>

        <button type="submit" class="auth-submit-btn">Zaloguj</button>
    </form>

    <p class="auth-switch">Nie posiadasz konta? <a href="{{ route('register') }}">Załóż konto</a></p>
</div>
@endsection