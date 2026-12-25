<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/medicines');
        }
        return response()->view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $loginInput)->first();

        if (!$user && $field === 'username') {
            $user = User::where('email', $loginInput)->first();
        }

        if (!$user || (property_exists($user, 'is_active') && !$user->is_active)) {
            return back()->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'ইউজারনেম/ইমেইল বা অ্যাকাউন্ট সঠিক নয়।']);
        }

        if (!Auth::attempt(['email' => $user->email, 'password' => $password], $remember)) {
            return back()->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'পাসওয়ার্ড সঠিক নয়।']);
        }

        $request->session()->regenerate();
        return redirect()->intended('/medicines');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
