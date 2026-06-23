@props(['categories', 'priorities', 'sort', 'dir', 'showStatus' => false])

<form method="GET" class="filter-bar">
    @if($showStatus)
        <div class="filter-field">
            <label for="filter-status">Status</label>
            <select name="status" id="filter-status" onchange="this.form.submit()">
                <option value="">Wszystkie</option>
                <option value="OPEN" @selected(request('status') === 'OPEN')>Otwarte</option>
                <option value="IN_PROGRESS" @selected(request('status') === 'IN_PROGRESS')>W trakcie</option>
                <option value="CLOSED" @selected(request('status') === 'CLOSED')>Zamknięte</option>
            </select>
        </div>
    @endif

    <div class="filter-field">
        <label for="filter-category">Kategoria</label>
        <select name="category_id" id="filter-category" onchange="this.form.submit()">
            <option value="">Wszystkie</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="filter-field">
        <label for="filter-priority">Priorytet</label>
        <select name="priority_id" id="filter-priority" onchange="this.form.submit()">
            <option value="">Wszystkie</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority->id }}" @selected((string) request('priority_id') === (string) $priority->id)>{{ $priority->name }}</option>
            @endforeach
        </select>
    </div>

    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    @if(request('status') || request('category_id') || request('priority_id'))
        <a href="{{ request()->url() }}" class="filter-clear">Wyczyść filtry</a>
    @endif
</form>
