@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

<div class="tickets-header">
    <h1 class="page-title">{{ Auth::user()->role === 'STAFF' || Auth::user()->role === 'ADMIN' ? 'Wszystkie zgłoszenia' : 'Moje zgłoszenia' }}</h1>
</div>

<div class="tickets-container">
    <x-ticket-filters :categories="$categories" :priorities="$priorities" :sort="$sort" :dir="$dir" :show-status="true" />

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <x-sortable-th column="id" label="ID" :current-sort="$sort" :current-dir="$dir" />
                    <th>Temat</th>
                    <th>Kategoria</th>
                    <x-sortable-th column="status" label="Status" :current-sort="$sort" :current-dir="$dir" />
                    <th>Opiekun</th>
                    <x-sortable-th column="created_at" label="Data" :current-sort="$sort" :current-dir="$dir" />
                </tr>
            </thead>
            <tbody>
                @forelse($myTickets as $ticket)
                    <tr>
                        <td title="Priorytet: {{ $ticket->priority->name ?? 'Normalny' }}">
                            <span class="priority-dot priority-dot-{{ $ticket->priority_id }}"></span>#{{ $ticket->id }}
                        </td>
                        <td><a href="{{ route('tickets.show', $ticket->id) }}" class="ticket-title-link">{{ $ticket->title }}</a></td>
                        <td>{{ $ticket->category->name ?? 'Brak' }}</td>
                        <td>
                            <span class="status-pill status-{{ strtolower($ticket->status) }}">
                                {{ $ticket->statusLabel }}
                            </span>
                        </td>
                        <td>
                            @if($ticket->assigned_to)
                                <span class="assignee-chip">
                                    @if($ticket->assignedStaff && $ticket->assignedStaff->avatar_url)
                                        <img src="{{ $ticket->assignedStaff->avatar_url }}" alt="{{ $ticket->assignedStaff->name }}" class="assignee-avatar">
                                    @else
                                        <span class="assignee-avatar">{{ $ticket->assignedStaff->initials ?? '?' }}</span>
                                    @endif
                                    {{ $ticket->assignedStaff->name ?? 'Pracownik' }}
                                </span>
                            @elseif(Auth::user()->role === 'STAFF')
                                <form action="{{ route('tickets.claim', $ticket->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-claim">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                                        Przejmij
                                    </button>
                                </form>
                            @else
                                <span class="assignee-waiting">Oczekuje</span>
                            @endif
                        </td>
                        <td>{{ $ticket->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">
                            Brak zgłoszeń do wyświetlenia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $myTickets->links() }}
</div>

@endsection