<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view ('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $role = $user->role;

            // Log login activity
            ActivityLog::log('login', $user, "User logged in: {$user->name} ({$user->username})");

            // redirect sesuai role
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'kasir') {
                return redirect()->route('kasir.dashboard');
            } elseif ($role === 'owner') {
                return redirect()->route('owner.dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah',
        ]);
    }

    // logout
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log logout activity before logout
        if ($user) {
            ActivityLog::log('logout', $user, "User logged out: {$user->name} ({$user->username})");
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
