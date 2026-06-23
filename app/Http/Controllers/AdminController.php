<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users_count' => User::count(),
            'categories_count' => Category::count(),
            'staff_count' => User::where('role', 'STAFF')->count(),
        ];

        $ticketStats = [
            'open' => Ticket::where('status', 'OPEN')->count(),
            'in_progress' => Ticket::where('status', 'IN_PROGRESS')->count(),
            'closed' => Ticket::where('status', 'CLOSED')->count(),
        ];

        $recentTickets = Ticket::with(['user', 'category'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'ticketStats', 'recentTickets'));
    }

    public function usersList(Request $request)
    {
        $sort = $request->get('sort') === 'name' ? 'name' : 'id';
        $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $allUsers = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('admin.users', compact('allUsers', 'sort', 'dir'));
    }

    public function destroyUser(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Nie możesz usunąć własnego konta!');
        }

        $user->delete();
        return back()->with('success', 'Użytkownik został usunięty.');
    }

    public function updateUser(Request $request, User $user)
    {
        // Walidujemy ręcznie (zamiast $request->validate), żeby przy błędzie
        // móc dorzucić "open_edit_user" — widok użyje tego, by z powrotem
        // otworzyć modal edycji właśnie tego użytkownika z komunikatami.
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:CLIENT,STAFF,ADMIN',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_edit_user', $user->id);
        }

        $user->update($request->only('name', 'email', 'role', 'description'));

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);
        }

        return back()->with('success', 'Dane użytkownika zostały zaktualizowane.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:CLIENT,STAFF,ADMIN']);
        
        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Rola użytkownika została zmieniona.');
    }

    public function categoriesIndex()
    {
        $categories = Category::orderBy('id')->paginate(10);
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ], [], [
            'name' => 'nazwa', // globalnie "name" = "imię i nazwisko" (dla użytkowników) — tu chcemy "nazwa"
        ]);

        Category::create(['name' => $request->name]);

        return back()->with('success', 'Kategoria została dodana pomyślnie!');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->tickets()->exists()) {
            return back()->with('error', 'Nie można usunąć tej kategorii, ponieważ są do niej przypisane zgłoszenia.');
        }

        $category->delete();
        return back()->with('success', 'Kategoria została usunięta.');
    }
}
