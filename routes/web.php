<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ContactController;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;

Route::get('/', function () {
    $team = User::where('role', 'STAFF')->orderBy('id')->get();

    return view('welcome', [
        'categories' => Category::all(),
        'resolvedTicketsCount' => Ticket::where('status', 'CLOSED')->count(),
        'team' => $team,
    ]);
});

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'storeClient'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// KAŻDY ZALOGOWANY (KLIENT, STAFF, ADMIN)
Route::middleware(['auth'])->group(function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/history', [TicketController::class, 'closed'])->name('tickets.closed');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/comment', [TicketController::class, 'addComment'])->name('tickets.comment');
});

// KLIENT
Route::middleware(['auth', 'role:CLIENT'])->group(function () {
    Route::get('/ticket/new', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/ticket/new', [TicketController::class, 'store'])->name('tickets.store');
});

// PRACOWNIK
Route::middleware(['auth', 'role:STAFF'])->group(function () {
    Route::get('/my-work', [TicketController::class, 'myWork'])->name('tickets.my-work');
    Route::post('/tickets/{ticket}/claim', [TicketController::class, 'claim'])->name('tickets.claim');
    Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
});

//ADMIN
Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'usersList'])->name('admin.users.index');
    
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::patch('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.updateRole');
    
    Route::get('/register-staff', [AuthController::class, 'showStaffRegister'])->name('admin.register-staff');
    Route::post('/register-staff', [AuthController::class, 'storeStaff'])->name('admin.store-staff');

    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('admin.categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    
});