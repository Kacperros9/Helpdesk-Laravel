<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function authenticate(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $panelRoute = Auth::user()->role === 'ADMIN' ? route('admin.dashboard') : route('tickets.index');

            return redirect()->intended($panelRoute)->with('success', 'Zalogowano pomyślnie!');
        }

        return back()->withErrors([
            'credentials' => 'Podane dane są nieprawidłowe.',
        ]);
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function storeClient(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', Password::min(8)->mixedCase()->symbols()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'CLIENT',
        ]);

        return redirect()->route('login')->with('success', 'Konto utworzone!');
    }

    public function showStaffRegister() {
        return view('auth.register-staff');
    }

    public function storeStaff(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', Password::min(8)->mixedCase()->symbols()],
            'role' => 'required|in:STAFF,ADMIN',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string|max:1000',
        ]);

        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('avatars', 'public')
            : null;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'avatar' => $avatarPath,
            'description' => $request->description,
        ]);

        // return redirect()->back()->with('success', 'Dodano pracownika.');
        return back()->with('success', 'Konto pracownika zostało utworzone pomyślnie!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Zostałeś wylogowany.');
    }
}