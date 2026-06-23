@extends('layouts.admin')

@section('admin_content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

    <h1 class="page-title">Panel główny</h1>

    <h2 class="panel-section-title">Statystyki</h2>
    <div class="stats-row">
        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <div>
                <span class="stat-value">{{ $stats['users_count'] }}</span>
                <span class="stat-name">Użytkownicy</span>
            </div>
        </div>

        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41L13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><circle cx="7" cy="7" r="1"></circle></svg>
            <div>
                <span class="stat-value">{{ $stats['categories_count'] }}</span>
                <span class="stat-name">Kategorie</span>
            </div>
        </div>

        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            <div>
                <span class="stat-value">{{ $stats['staff_count'] }}</span>
                <span class="stat-name">Pracownicy</span>
            </div>
        </div>
    </div>

    <h2 class="panel-section-title panel-section-title-spaced">Zgłoszenia</h2>
    <div class="stats-row">
        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <span class="stat-value">{{ $ticketStats['open'] }}</span>
                <span class="stat-name">Otwarte</span>
            </div>
        </div>

        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <div>
                <span class="stat-value">{{ $ticketStats['in_progress'] }}</span>
                <span class="stat-name">W trakcie</span>
            </div>
        </div>

        <div class="stat-item">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 9.01"></polyline></svg>
            <div>
                <span class="stat-value">{{ $ticketStats['closed'] }}</span>
                <span class="stat-name">Zamknięte</span>
            </div>
        </div>
    </div>

    <h2 class="panel-section-title panel-section-title-spaced">Ostatnie zgłoszenia</h2>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Temat</th>
                    <th>Klient</th>
                    <th>Kategoria</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTickets as $ticket)
                    <tr>
                        <td>#{{ $ticket->id }}</td>
                        <td><a href="{{ route('tickets.show', $ticket->id) }}" class="ticket-title-link">{{ $ticket->title }}</a></td>
                        <td>{{ $ticket->user->name ?? '—' }}</td>
                        <td>{{ $ticket->category->name ?? 'Brak' }}</td>
                        <td>
                            <span class="status-pill status-{{ strtolower($ticket->status) }}">{{ $ticket->statusLabel }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">
                            Brak zgłoszeń w systemie.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
