<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Category;
use App\Models\Priority;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        $priorities = Priority::orderBy('weight', 'asc')->get();

        return view('tickets.create', compact('categories', 'priorities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'priority_id' => 'required|exists:priorities,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Ticket::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'priority_id' => $request->priority_id,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'OPEN',
        ]);

        return redirect('/tickets')->with('success', 'Twoje zgłoszenie zostało dodane pomyślnie!');
    }

public function index(Request $request)
{
    $user = auth()->user();

    $sort = in_array($request->get('sort'), ['id', 'status', 'created_at']) ? $request->get('sort') : 'created_at';
    $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

    if ($user->role === 'STAFF' || $user->role === 'ADMIN') {
        $query = Ticket::with(['category', 'priority', 'user', 'assignedStaff']);
    } else {
        $query = Ticket::with(['category', 'priority'])->where('user_id', $user->id);
    }

    $this->applyTicketFilters($query, $request);

    $myTickets = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

    $categories = Category::all();
    $priorities = Priority::orderBy('weight')->get();

    return view('tickets.index', compact('myTickets', 'categories', 'priorities', 'sort', 'dir'));
}

private function applyTicketFilters($query, Request $request): void
{
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }
    if ($request->filled('priority_id')) {
        $query->where('priority_id', $request->priority_id);
    }
}

    public function claim(Ticket $ticket)
    {
        if ($ticket->assigned_to !== null) {
            return redirect()->back()->with('error', 'To zgłoszenie ma już opiekuna.');
        }

        $ticket->update([
            'assigned_to' => auth()->id(),
            'status' => 'IN_PROGRESS'
        ]);

        return redirect()->back()->with('success', 'Zgłoszenie zostało przypisane do Ciebie!');
    }

    public function myWork(Request $request)
    {
        $sort = in_array($request->get('sort'), ['id', 'status']) ? $request->get('sort') : 'priority_id';
        $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

        $query = Ticket::with(['category', 'priority', 'user'])
            ->where('assigned_to', auth()->id())
            ->where('status', '!=', 'CLOSED');

        $this->applyTicketFilters($query, $request);

        $tickets = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        $categories = Category::all();
        $priorities = Priority::orderBy('weight')->get();

        return view('tickets.my_work', compact('tickets', 'categories', 'priorities', 'sort', 'dir'));
    }

    public function show(Ticket $ticket)
    {
        if (auth()->user()->role === 'CLIENT' && $ticket->user_id !== auth()->id()) {
            abort(403);
        }

        $ticket->load('comments.user');

        return view('tickets.show', compact('ticket'));
    }

    public function addComment(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        $isOwner = $ticket->user_id === $user->id;
        $isAssignedStaff = $ticket->assigned_to === $user->id;

        if (! $isOwner && ! $isAssignedStaff && $user->role !== 'ADMIN') {
            return redirect()->back()->with('error', 'Nie możesz komentować tego zgłoszenia, bo nie jesteś do niego przypisany!');
        }

        $request->validate(['content' => 'required|string']);

        \App\Models\Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'content' => $request->content
        ]);

        return redirect()->route('tickets.show', $ticket->id)->with('success', 'Wiadomość wysłana! 📨');
    }
    
    public function close(Ticket $ticket)
    {
        if (auth()->user()->role === 'CLIENT') {
            abort(403);
        }
        
        $ticket->update(['status' => 'CLOSED']);
        return redirect()->back()->with('success', 'Zgłoszenie zamknięte! 🏁');
    }


    public function closed(Request $request)
{
    $user = auth()->user();

    $sort = in_array($request->get('sort'), ['id', 'created_at']) ? $request->get('sort') : 'created_at';
    $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

    $query = Ticket::with('category')->where('status', 'CLOSED');

    if ($user->role === 'STAFF') {
        $query->where('assigned_to', $user->id);
    } else {
        $query->where('user_id', $user->id);
    }

    $this->applyTicketFilters($query, $request);

    $tickets = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

    $categories = Category::all();
    $priorities = Priority::orderBy('weight')->get();

    return view('tickets.closed', compact('tickets', 'categories', 'priorities', 'sort', 'dir'));
}

    
}