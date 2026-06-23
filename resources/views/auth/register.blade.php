@extends('layouts.app')

@section('content')
<div class="auth-page">
    <h2 class="auth-title">Załóż konto Klienta</h2>

    <form action="{{ route('register.store') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="form-group">
            <label>Imię i Nazwisko:</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Jan Kowalski" required>
            <div class="error-text">@error('name'){{ $message }}@enderror</div>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="np. jan.kowalski@email.com" required>
            <div class="error-text">@error('email'){{ $message }}@enderror</div>
        </div>

        <div class="form-group">
            <label>Hasło:</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" pattern="(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}" required>
            <small class="field-hint">* min. 8 znaków, w tym 1 wielka litera i 1 znak specjalny</small>
            <div class="error-text">@error('password'){{ $message }}@enderror</div>
        </div>

        <button type="submit" class="auth-submit-btn">Zarejestruj się</button>
    </form>

    <p class="auth-switch">Masz już konto? <a href="{{ route('login') }}">Zaloguj się</a></p>
</div>
@endsection