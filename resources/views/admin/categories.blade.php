@extends('layouts.admin')

@section('admin_content')
    <h1 class="page-title">Kategorie</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="inline-add" novalidate>
        @csrf
        <div class="inline-add-field">
            <input type="text" name="name" class="inline-add-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nazwa nowej kategorii" required>
            @error('name')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="inline-add-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Dodaj
        </button>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nazwa</th>
                    <th class="text-right">Akcje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->name }}</td>
                    <td class="text-right">
                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">Usuń</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $categories->links() }}
@endsection