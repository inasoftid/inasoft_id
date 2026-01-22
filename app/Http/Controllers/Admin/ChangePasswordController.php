<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChangePasswordController extends Controller
{
    // Default admin password (should match AuthController)
    private const ADMIN_PASSWORD = 'admin123';

    public function index()
    {
        return Inertia::render('Admin/ChangePassword');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password baru minimal 6 karakter',
            'confirm_password.required' => 'Konfirmasi password harus diisi',
            'confirm_password.same' => 'Konfirmasi password tidak cocok',
        ]);

        // Check current password
        $storedPassword = session('admin_password', self::ADMIN_PASSWORD);

        if ($request->current_password !== $storedPassword) {
            return back()->withErrors([
                'current_password' => 'Password saat ini salah!'
            ]);
        }

        // Store new password in session (in production, this should be stored in database)
        session(['admin_password' => $request->new_password]);

        return redirect()->route('admin.change-password')->with('success', 'Password berhasil diubah!');
    }
}
