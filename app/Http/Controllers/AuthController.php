<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    // Default admin credentials
    private const ADMIN_USERNAME = 'admin';
    private const ADMIN_PASSWORD = 'admin123';

    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect('/admin');
        }
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Get stored password (from session if changed, otherwise default)
        $storedPassword = session('admin_password', self::ADMIN_PASSWORD);

        if ($username === self::ADMIN_USERNAME && $password === $storedPassword) {
            session(['admin_logged_in' => true, 'admin_username' => $username]);
            return Inertia::location('/admin');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah!'
        ])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_username']);
        return redirect()->route('login');
    }
}
