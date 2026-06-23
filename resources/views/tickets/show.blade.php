@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tickets.css') }}">

<div class="ticket-view">

    <div class="ticket-view-head">
        <h1 class="ticket-view-title">
            <span class="ticket-view-id">#{{ $ticket->id }}</span> {{ $ticket->title }}
        </h1>
        <div class="ticket-tags">
            <span class="status-pill status-{{ strtolower($ticket->status) }}">{{ $ticket->statusLabel }}</span>

            <span class="ticket-tag ticket-tag-cat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41L13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><circle cx="7" cy="7" r="1"></circle></svg>
                Kategoria: <strong>{{ $ticket->category->name }}</strong>
            </span>

            <span class="ticket-tag ticket-tag-prio-{{ $ticket->priority_id }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                Priorytet: <strong>{{ $ticket->priority->name }}</strong>
            </span>
        </div>
    </div>

    @php
        $other = Auth::id() === $ticket->user_id ? $ticket->assignedStaff : $ticket->user;
    @endphp

    @if($other)
        <div class="convo-with">
            @if($other->avatar_url)
                <img src="{{ $other->avatar_url }}" alt="{{ $other->name }}" class="convo-avatar">
            @else
                <span class="convo-avatar">{{ $other->initials }}</span>
            @endif
            <div class="convo-person-info">
                <span class="convo-with-label">Rozmawiasz z</span>
                <span class="convo-person-name">{{ $other->name }}</span>
                <a href="mailto:{{ $other->email }}" class="convo-person-email">{{ $other->email }}</a>
            </div>
        </div>
    @else
        <div class="convo-with">
            <span class="convo-avatar convo-avatar-waiting">…</span>
            <div class="convo-person-info">
                <span class="convo-with-label">Rozmowa</span>
                <span class="convo-person-name">Oczekiwanie na przypisanie pracownika</span>
            </div>
        </div>
    @endif

    <div class="ticket-desc">
        <span class="ticket-desc-label">Opis problemu</span>
        <p>{{ $ticket->description }}</p>
    </div>

    <div class="chat-window">
        @foreach($ticket->comments as $comment)
            <div class="message-wrapper {{ $comment->user_id == Auth::id() ? 'message-mine' : 'message-theirs' }}">
                <div class="message-bubble {{ $comment->user_id == Auth::id() ? 'bubble-mine' : 'bubble-theirs' }}">
                    <strong class="message-author">{{ $comment->user->name }}</strong>
                    {{ $comment->content }}
                </div>
                <span class="message-time">{{ $comment->created_at->format('d.m H:i') }}</span>
            </div>
        @endforeach

        @if($ticket->comments->isEmpty())
            <div class="empty-chat">To zgłoszenie nie ma jeszcze żadnych odpowiedzi.</div>
        @endif
    </div>

    @if($ticket->status === 'CLOSED')
        <div class="alert-closed">
            <strong>To zgłoszenie zostało zamknięte.</strong><br>Nie można dodawać nowych odpowiedzi.
        </div>

    @elseif(Auth::id() === $ticket->user_id || Auth::id() === $ticket->assigned_to || Auth::user()->role === 'ADMIN')
        <form action="{{ route('tickets.comment', $ticket->id) }}" method="POST" class="chat-form" novalidate>
            @csrf
            <div class="chat-input-wrap">
                <input type="text" name="content" class="form-control @error('content') is-invalid @enderror" value="{{ old('content') }}" placeholder="Napisz odpowiedź..." required autocomplete="off">
                @error('content')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn-submit btn-send">Wyślij ➤</button>
        </form>

    @elseif(Auth::user()->role === 'STAFF')
        <div class="staff-lock-info">
            @if(!$ticket->assigned_to)
                <h4>To zgłoszenie jest wolne</h4>
                <p>Aby odpisać klientowi, musisz najpierw je przejąć.</p>
                <form action="{{ route('tickets.claim', $ticket->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-claim btn-claim-lg">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                        Przejmij zgłoszenie
                    </button>
                </form>
            @else
                <span>Nie możesz tu pisać. Opiekunem tego zgłoszenia jest:</span>
                <span class="assignee-chip">
                    @if($ticket->assignedStaff->avatar_url)
                        <img src="{{ $ticket->assignedStaff->avatar_url }}" alt="{{ $ticket->assignedStaff->name }}" class="assignee-avatar">
                    @else
                        <span class="assignee-avatar">{{ $ticket->assignedStaff->initials }}</span>
                    @endif
                    {{ $ticket->assignedStaff->name }}
                </span>
            @endif
        </div>
    @endif

    @if((Auth::user()->role === 'STAFF' || Auth::user()->role === 'ADMIN') && $ticket->status !== 'CLOSED')
        <div class="ticket-close-bar">
            <span>Czy problem został rozwiązany?</span>
            <form action="{{ route('tickets.close', $ticket->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-close-ticket">Zamknij zgłoszenie</button>
            </form>
        </div>
    @endif

</div>
@endsection
