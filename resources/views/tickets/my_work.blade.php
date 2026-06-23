@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

<div class="tickets-header">
    @if(Auth::user()->role === 'STAFF')
        <h1 class="page-title">Moje zadania - w realizacji</h1>
    @else
        <h1 class="page-title">Moje zgłoszenia - w realizacji</h1>
    @endif
</div>

<div class="tickets-container">

    <x-ticket-filters :categories="$categories" :priorities="$priorities" :sort="$sort" :dir="$dir" />

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <x-sortable-th column="id" label="ID" :current-sort="$sort" :current-dir="$dir" />
                    <th>Klient</th>
                    <th>Temat</th>
                    <x-sortable-th column="status" label="Status" :current-sort="$sort" :current-dir="$dir" />
                    <th class="text-right">Akcja</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td title="Priorytet: {{ $ticket->priority->name }}">
                            <span class="priority-dot priority-dot-{{ $ticket->priority_id }}"></span>#{{ $ticket->id }}
                        </td>
                        <td>{{ $ticket->user->name }}</td>

                        <td>
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="ticket-title-link">
                                {{ $ticket->title }}
                            </a>
                        </td>

                        <td>
                            <span class="status-pill status-in_progress">{{ $ticket->statusLabel }}</span>
                        </td>

                        <td class="text-right">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn-claim">
                                Otwórz
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">
                            Nie masz obecnie przypisanych żadnych zadań. Przejmij coś z głównej listy!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tickets->links() }}
</div>
@endsection