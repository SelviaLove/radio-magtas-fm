<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail = env('ADMIN_EMAIL', 'admin@magtasfm.test');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        if ($credentials['email'] !== $adminEmail || ! hash_equals($adminPassword, $credentials['password'])) {
            return back()->with('error', 'Email atau password admin tidak sesuai.')->onlyInput('email');
        }

        $request->session()->put('admin_logged_in', true);
        $request->session()->put('admin_email', $adminEmail);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_logged_in', 'admin_email']);

        return redirect()->route('home');
    }
}
