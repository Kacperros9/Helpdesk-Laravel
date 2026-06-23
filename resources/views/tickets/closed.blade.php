@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

<div class="tickets-header">
    @if(Auth::user()->role === 'STAFF')
        <h1 class="page-title">Moje zadania - zakończone</h1>
    @else
        <h1 class="page-title">Moje zgłoszenia - zakończone</h1>
    @endif
</div>

<div class="tickets-container">

    <x-ticket-filters :categories="$categories" :priorities="$priorities" :sort="$sort" :dir="$dir" />

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <x-sortable-th column="id" label="ID" :current-sort="$sort" :current-dir="$dir" />
                    <th>Temat</th>
                    <th>Kategoria</th>
                    <x-sortable-th column="created_at" label="Rozwiązano" :current-sort="$sort" :current-dir="$dir" />
                    <th class="text-right">Akcja</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr class="row-archived">
                        <td>#{{ $ticket->id }}</td>

                        <td>
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="ticket-title-link">{{ $ticket->title }}</a>
                        </td>

                        <td>{{ $ticket->category->name }}</td>

                        <td>{{ \Carbon\Carbon::parse($ticket->created_at)->format('d.m.Y H:i') }}</td>

                        <td class="text-right">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn-cancel">
                                Podgląd
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">
                            Brak zakończonych zgłoszeń w archiwum.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tickets->links() }}
</div>
@endsection