<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle a new registration request.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('todos.index')->with('success', 'Akun berhasil dibuat!');
    }

    /**
     * Display the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Attempt to authenticate the user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // Check if login is email
        if (filter_var($request->login, FILTER_VALIDATE_EMAIL)) {
            $loginCredentials = [
                'email' => $request->login,
                'password' => $request->password
            ];
        } else {
            // Try to find user by name (case insensitive)
            $user = User::whereRaw('LOWER(name) = ?', [strtolower($request->login)])->first();
            
            if (!$user) {
                return back()->withErrors([
                    'login' => 'Email/Nama atau password salah.',
                ])->onlyInput('login');
            }
            
            $loginCredentials = [
                'email' => $user->email,
                'password' => $request->password
            ];
        }

        if (! Auth::attempt($loginCredentials, $remember)) {
            return back()->withErrors([
                'login' => 'Email/Nama atau password salah.',
            ])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('todos.index'))->with('success', 'Berhasil masuk!');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }
}
