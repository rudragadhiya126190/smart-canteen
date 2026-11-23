<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'owner'
                ? redirect()->route('owner.dashboard')
                : redirect()->route('student.home');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // सिंगल लॉगिन: ईमेल और पासवर्ड से यूज़र चेक करें
        if (Auth::attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // यदि ओनर का स्पेसिफिक अकाउंट है तो सीधा Owner Dashboard खुलेगा
            if ($user->role === 'owner') {
                return redirect()
                    ->intended(route('owner.dashboard'))
                    ->with('success', "Welcome back, {$user->name}! Owner Dashboard is ready.");
            }

            // बाकी सभी अकाउंट्स सीधे Student Site खोलेंगे
            return redirect()
                ->intended(route('student.home'))
                ->with('success', "Welcome back, {$user->name}! Ready to order?");
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Invalid Email or Password. Please try again.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'owner'
                ? redirect()->route('owner.dashboard')
                : redirect()->route('student.home');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'digits:10'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role'     => 'student',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('student.home')
            ->with('success', "Account created! Welcome to Smart Canteen, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been signed out securely.');
    }
}