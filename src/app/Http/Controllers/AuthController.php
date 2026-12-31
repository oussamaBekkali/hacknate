<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,company', // admin only via seeder
            'formation' => 'nullable|string', 'skills' => 'nullable|string',
            'cv_url' => 'nullable|url', 'company_name' => 'nullable|string',
            'city' => 'nullable|string',
        ]);
        $user = User::create($data);
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($cred)) return back()->withErrors(['email' => 'Identifiants invalides.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }
    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('offers.index');
    }
}
