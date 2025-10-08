<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Models\Drug;

class PublicController extends Controller
{
    // GET /
    public function showLogin()
    {
        // resources/views/layouts/login.blade.php
        return view('layouts.login');
    }

    // POST /login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Demo public credentials
        if (strtolower($data['email']) === 'guest@example.com' && $data['password'] === 'guest123') {
            // mark session as "logged in" for public area
            $request->session()->put('is_public_logged_in', true);

            // If you want to support "intended" redirects back to protected page:
            // $intended = $request->session()->pull('url.intended');
            // return redirect()->to($intended ?? route('public.dashboard'));

            return redirect()->route('public.dashboard');
        }

        return back()
            ->withInput(['email' => $data['email']])
            ->with('error', 'Invalid public credentials. Use guest@example.com / guest123 for demo.');
    }

    // GET /dashboard
    public function dashboard(Request $request)
    {
        if (! $request->session()->get('is_public_logged_in')) {
            // remember where the user wanted to go
            $request->session()->put('url.intended', url()->current());
            return redirect()->route('public.login')->with('error', 'Please log in first.');
        }


        // resources/views/layouts/dashboard.blade.php
        return view('layouts.dashboard', []);
    }

    // POST /logout
    public function logout(Request $request)
    {
        $request->session()->forget('is_public_logged_in');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.login')->with('success', 'Logged out.');
    }

    public function getReportView()
    {

        $drugs = Drug::all();
        return view('layouts.reports', ['drugs' => $drugs]);
    }
}
