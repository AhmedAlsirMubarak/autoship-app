<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    private function homeRoute(): string {
        $user = Auth::user();
        return $user?->hasRole('buyer') ? route('portal.dashboard') : route('dashboard');
    }

    public function showLogin() {
        return Auth::check() ? redirect($this->homeRoute()) : view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'This account has been disabled. Please contact an administrator.'])->onlyInput('email');
            }
            $request->session()->regenerate();
            return redirect()->intended($this->homeRoute());
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
