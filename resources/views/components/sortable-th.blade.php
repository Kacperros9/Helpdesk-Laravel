@props(['column', 'label', 'currentSort', 'currentDir', 'align' => null])

@php
    $isActive = $currentSort === $column;
    $nextDir = $isActive && $currentDir === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $column, 'dir' => $nextDir]);
@endphp

<th @if($align) class="{{ $align }}" @endif>
    <a href="{{ $url }}" class="sort-link @if($isActive) sort-link-active @endif">
        {{ $label }}
        @if($isActive)
            <span class="sort-arrow">{{ $currentDir === 'asc' ? '▲' : '▼' }}</span>
        @else
            <span class="sort-arrow sort-arrow-idle">⇅</span>
        @endif
    </a>
</th>
