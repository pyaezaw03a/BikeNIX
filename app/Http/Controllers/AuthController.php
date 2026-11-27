<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($credentials['login']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $attempts = [];
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $attempts[] = ['email' => strtolower($login), 'password' => $password];
        } else {
            $attempts[] = ['username' => strtolower($login), 'password' => $password];
            $attempts[] = ['email' => strtolower($login), 'password' => $password];
        }

        foreach ($attempts as $attempt) {
            if (Auth::attempt($attempt, $remember)) {
                $request->session()->regenerate();

                if (Auth::user()->isAdmin()) {
                    return redirect()->intended(route('admin.index'));
                }

                return redirect()->intended(route('home'));
            }
        }

        return back()->withErrors([
            'login' => 'Invalid email/username or password.',
        ])->onlyInput('login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:64', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $email = strtolower($data['email']);
        if (User::where('email', $email)->where('role', 'user')->exists()) {
            return back()->withErrors(['email' => 'An account with this email already exists.'])->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'username' => strtolower($data['username']),
            'email' => $email,
            'password' => $data['password'], // hashed cast on User model
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Welcome to BikeNix — post your first bike review.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
