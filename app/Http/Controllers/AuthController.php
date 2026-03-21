<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController
{
    public function create()
    {
        return Inertia::render('login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => 'required',
            'password' => 'required'
        ]);

        $field = preg_match('/^\d+$/', $credentials['identifier'])
        ? 'nisn'
        : 'username';

        if (Auth::attempt([
            $field => $credentials['identifier'],
            'password' => $credentials['password']
        ])) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }
        return back()->withErrors([
            'identifier' => 'Login gagal'
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}
