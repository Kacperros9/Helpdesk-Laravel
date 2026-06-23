@extends('layouts.admin')

@section('admin_content')
<h1 class="page-title">Dodaj pracownika</h1>

<form action="{{ route('admin.store-staff') }}" method="POST" class="auth-form form-narrow" enctype="multipart/form-data" novalidate>
    @csrf

    <div class="form-group">
        <label>Zdjęcie (opcjonalnie):</label>
        <div class="avatar-upload">
            <span class="avatar-upload-preview" id="avatarPreview">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </span>
            <label for="avatarInput" class="avatar-upload-btn">Wybierz zdjęcie</label>
            <input type="file" name="avatar" id="avatarInput" accept="image/png,image/jpeg,image/webp" class="avatar-upload-input @error('avatar') is-invalid @enderror">
        </div>
        <small class="field-hint">* JPG, PNG lub WEBP, maks. 2 MB</small>
        <div class="error-text">@error('avatar'){{ $message }}@enderror</div>
    </div>

    <div class="form-group">
        <label>Imię i nazwisko:</label>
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

    <div class="form-group">
        <label>Rola systemowa:</label>
        <select name="role" class="form-control @error('role') is-invalid @enderror">
            <option value="STAFF" {{ old('role') == 'STAFF' ? 'selected' : '' }}>Pracownik (Serwisant)</option>
            <option value="ADMIN" {{ old('role') == 'ADMIN' ? 'selected' : '' }}>Administrator</option>
        </select>
        <div class="error-text">@error('role'){{ $message }}@enderror</div>
    </div>

    <div class="form-group">
        <label>Opis (opcjonalnie):</label>
        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Krótka notatka o pracowniku, np. dział, specjalizacja...">{{ old('description') }}</textarea>
        <div class="error-text">@error('description'){{ $message }}@enderror</div>
    </div>

    <button type="submit" class="btn-staff">Utwórz konto pracownika</button>
</form>

<script>
    document.getElementById('avatarInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('avatarPreview');
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.innerHTML = '<img src="' + ev.target.result + '" alt="Podgląd zdjęcia">';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection