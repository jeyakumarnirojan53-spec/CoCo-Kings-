<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function show() { return Auth::check() ? redirect()->route('dashboard') : view('login'); }
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c, $r->boolean('remember'))) { $r->session()->regenerate(); return redirect()->intended('/'); }
        return back()->withErrors(['email' => 'Invalid email or password'])->onlyInput('email');
    }
    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
