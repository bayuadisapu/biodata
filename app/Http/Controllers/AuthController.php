<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\LoginActivity;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        if (Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            
            // Record success
            LoginActivity::create([
                'user_id' => Auth::id(),
                'email' => $request->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            return redirect()->intended('dashboard');
        }

        RateLimiter::hit($throttleKey, 180);

        // Record failed login
        LoginActivity::create([
            'user_id' => $user ? $user->id : null,
            'email' => $request->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'failed',
        ]);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'tanggal_lahir' => 'required|date',
            'country' => 'required|string|max:100',
        ]);

        // Calculate age
        $birthDate = new \DateTime($request->tanggal_lahir);
        $today = new \DateTime();
        $age = $today->diff($birthDate)->y;

        // Pre-validation for Middleware Rules
        if ($age < 18) {
            return back()->withErrors(['tanggal_lahir' => 'Pendaftaran gagal: Usia Anda harus minimal 18 tahun.'])->withInput();
        }

        if ($request->country !== 'Indonesia') {
            return back()->withErrors(['country' => 'Pendaftaran gagal: Sistem ini hanya diperbolehkan untuk wilayah Indonesia.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'user',
            'age' => $age,
            'country' => $request->country,
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
