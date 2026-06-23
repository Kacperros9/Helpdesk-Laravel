@extends('layouts.admin')

@section('admin_content')
<h1 class="page-title">Użytkownicy</h1>

<form method="GET" class="filter-bar">
    <div class="filter-field">
        <label for="filter-role">Rola</label>
        <select name="role" id="filter-role" onchange="this.form.submit()">
            <option value="">Wszystkie</option>
            <option value="CLIENT" @selected(request('role') === 'CLIENT')>Klient</option>
            <option value="STAFF" @selected(request('role') === 'STAFF')>Pracownik</option>
            <option value="ADMIN" @selected(request('role') === 'ADMIN')>Administrator</option>
        </select>
    </div>

    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    @if(request('role'))
        <a href="{{ request()->url() }}" class="filter-clear">Wyczyść filtry</a>
    @endif
</form>

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <x-sortable-th column="id" label="ID" :current-sort="$sort" :current-dir="$dir" />
                <x-sortable-th column="name" label="Nazwa" :current-sort="$sort" :current-dir="$dir" />
                <th>Email</th>
                <th>Rola</th>
                <th class="text-right">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allUsers as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge-role role-{{ strtolower($u->role) }}">
                        {{ $u->roleLabel }}
                    </span>
                </td>
                <td class="text-right">
                    <button type="button" class="btn-edit" data-description="{{ $u->description }}"
                            onclick="openEditModal('{{ route('admin.users.update', $u) }}', '{{ $u->name }}', '{{ $u->email }}', '{{ $u->role }}', '{{ $u->avatar_url }}', this.dataset.description)">
                        Edytuj
                    </button>

                    @if($u->id !== auth()->id())
                        <button type="button" class="btn-delete"
                                onclick="openDeleteModal('{{ route('admin.users.destroy', $u) }}', '{{ $u->name }}')">
                            Usuń
                        </button>
                    @else
                        <span class="text-muted">(Ty)</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $allUsers->links() }}

<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <h3>Edytuj użytkownika</h3>
        <form id="editForm" method="POST" action="" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label>Zdjęcie:</label>
                <div class="avatar-upload">
                    <span class="avatar-upload-preview" id="editAvatarPreview">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </span>
                    <label for="editAvatarInput" class="avatar-upload-btn">Zmień zdjęcie</label>
                    <input type="file" name="avatar" id="editAvatarInput" accept="image/png,image/jpeg,image/webp" class="avatar-upload-input @error('avatar') is-invalid @enderror">
                </div>
                <small class="field-hint">* JPG, PNG lub WEBP, maks. 2 MB</small>
                <div class="error-text">@error('avatar'){{ $message }}@enderror</div>
            </div>
            <div class="form-group">
                <label>Nazwa:</label>
                <input type="text" name="name" id="editName" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" id="editEmail" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Rola:</label>
                <select name="role" id="editRole" class="form-control @error('role') is-invalid @enderror">
                    <option value="CLIENT" @selected(old('role') === 'CLIENT')>Klient</option>
                    <option value="STAFF" @selected(old('role') === 'STAFF')>Pracownik</option>
                    <option value="ADMIN" @selected(old('role') === 'ADMIN')>Administrator</option>
                </select>
                @error('role')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Opis:</label>
                <textarea name="description" id="editDescription" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
                @error('description')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeEditModal()">Anuluj</button>
                <button type="submit" class="btn-edit">Zapisz zmiany</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="modal-overlay">
    <div class="modal-content">
        <h3>Potwierdź usunięcie</h3>
        <p id="modalText"></p>
        <div class="modal-footer">
            <button type="button" class="btn-cancel-modal" onclick="closeDeleteModal()">Anuluj</button>

            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">Tak, usuń</button>
            </form>
        </div>
    </div>
</div>

<script>
    function setAvatarPreview(url) {
        const preview = document.getElementById('editAvatarPreview');
        preview.innerHTML = url
            ? '<img src="' + url + '" alt="Zdjęcie profilowe">'
            : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
    }

    function openEditModal(url, name, email, role, avatarUrl, description) {
        document.getElementById('editForm').action = url;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;
        document.getElementById('editDescription').value = description || '';
        document.getElementById('editAvatarInput').value = '';
        setAvatarPreview(avatarUrl);
        document.getElementById('editModal').style.display = 'block';
    }

    document.getElementById('editAvatarInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) { setAvatarPreview(ev.target.result); };
        reader.readAsDataURL(file);
    });

    function closeEditModal() { 
        document.getElementById('editModal').style.display = 'none'; 
    }
    function openDeleteModal(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('modalText').innerText = 'Czy na pewno chcesz usunąć użytkownika ' + name + '?';
        document.getElementById('deleteModal').style.display = 'block';
    }

    function closeDeleteModal() { 
        document.getElementById('deleteModal').style.display = 'none'; 
    }

    window.onclick = function(event) {
        if (event.target.className === 'modal-overlay') {
            closeEditModal();
            closeDeleteModal();
        }
    }
</script>

@if(session('open_edit_user'))
@php $reopenUser = \App\Models\User::find(session('open_edit_user')); @endphp
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('editForm').action = @json(route('admin.users.update', session('open_edit_user')));
        setAvatarPreview(@json($reopenUser->avatar_url ?? null));
        document.getElementById('editModal').style.display = 'block';
    });
</script>
@endif
@endsection