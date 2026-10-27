<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return Auth::check() ? redirect()->route('home') : view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $attempt = [
            'email' => Str::lower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ];

        // "true" keeps people signed in, so the iPhone app does not keep asking.
        if (! Auth::attempt($attempt, true)) {
            return back()
                ->withErrors(['email' => 'Those details do not match.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return Auth::check() ? redirect()->route('home') : view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72',
        ]);

        $email = Str::lower(trim($data['email']));

        // The users table needs a name; use the part of the email before the @.
        $name = Str::limit(Str::before($email, '@'), 80, '');

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
