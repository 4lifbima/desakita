<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginField = $request->login;
        $field = filter_var($loginField, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $loginField,
            'password' => $request->password,
        ];

        $user = User::where($field, $loginField)->first();

        if ($user && !$user->is_active) {
            return back()->withErrors(['login' => 'Akun Anda tidak aktif. Hubungi administrator.'])->withInput($request->only('login'));
        }

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            // Update last login
            auth()->user()->update(['last_login' => now()]);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Username/email atau password salah.'])->withInput($request->only('login'));
    }
}
