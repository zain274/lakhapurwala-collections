<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('products');
        }
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('Login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // ── ADMIN CHECK ──
        $adminEmail    = env('ADMIN_EMAIL', 'asadrasheed8787@gmail.com');
        $adminPassword = env('ADMIN_PASSWORD', 'admin123');

        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            session(['admin_logged_in' => true, 'admin_email' => $request->email]);
            return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
        }

        // ── NORMAL USER ──
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('products')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'Email ya password galat hai!',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        // Admin logout
        if (session('admin_logged_in')) {
            session()->forget(['admin_logged_in', 'admin_email']);
            return redirect()->route('login')->with('success', 'Logout ho gaye!');
        }

        // Normal user logout
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Logged out successfully!');
    }

    /**
     * Show register form
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('products');
        }
        return view('register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        return redirect()->route('products')->with('success', 'Registration successful!');
    }

    /**
     * Show OTP verify form
     */
    public function showVerify()
    {
        return view('verify-otp');
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        if ($request->otp === session('otp')) {
            session()->forget('otp');
            return redirect()->route('products')->with('success', 'Verified!');
        }

        return back()->withErrors(['otp' => 'Galat OTP hai!']);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $otp = rand(100000, 999999);
        session(['otp' => $otp]);
        // Mail bhejo yahan agar chahiye
        return back()->with('success', 'OTP dobara bhej diya!');
    }
}