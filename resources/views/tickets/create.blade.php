@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

<h1 class="page-title">Stwórz zgłoszenie</h1>

<form action="{{ route('tickets.store') }}" method="POST" class="auth-form ticket-create-form" novalidate>
    @csrf

    <div class="form-row">
        <div class="form-group">
            <label for="category_id">Kategoria:</label>
            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Wybierz kategorię...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <div class="error-text">@error('category_id'){{ $message }}@enderror</div>
        </div>

        <div class="form-group">
            <label for="priority_id">Priorytet:</label>
            <select name="priority_id" id="priority_id" class="form-control @error('priority_id') is-invalid @enderror" required>
                @foreach($priorities as $p)
                    <option value="{{ $p->id }}" {{ old('priority_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
            <div class="error-text">@error('priority_id'){{ $message }}@enderror</div>
        </div>
    </div>

    <div class="form-group">
        <label for="title">Temat zgłoszenia:</label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="np. Nie działa drukarka w pokoju 204" required>
        <div class="error-text">@error('title'){{ $message }}@enderror</div>
    </div>

    <div class="form-group">
        <label for="description">Opis problemu:</label>
        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="6" placeholder="Opisz dokładnie sytuację, a nasz zespół zajmie się tym jak najszybciej..." required>{{ old('description') }}</textarea>
        <div class="error-text">@error('description'){{ $message }}@enderror</div>
    </div>

    <div class="form-actions">
        <a href="{{ url('/') }}" class="btn-cancel">Anuluj</a>
        <button type="submit" class="btn-submit">Wyślij zgłoszenie</button>
    </div>
</form>
@endsection
