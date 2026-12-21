<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
public function showRegister() { return view('auth.register'); }

public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]);
    Auth::login(User::create($data));
    $request->session()->regenerate();
    return redirect('/courses');
}

public function login(Request $request)
{
    $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (! Auth::attempt($credentials)) {
        return back()->withErrors(['email' => 'Invalid email or password.']);
    }
    $request->session()->regenerate();
    return redirect()->intended('/courses');
}

public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}
}
