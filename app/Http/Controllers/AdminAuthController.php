<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    // Static admin credentials
    protected $admins = [
        'admin@business.com' => [
            'password' => 'admin123',
            'name' => 'Admin User',
            'role' => 'Administrator'
        ],
        'manager@business.com' => [
            'password' => 'manager123',
            'name' => 'Manager User',
            'role' => 'Manager'
        ],
        'supervisor@business.com' => [
            'password' => 'supervisor123',
            'name' => 'Supervisor User',
            'role' => 'Supervisor'
        ]
    ];

    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // Check if email exists and password matches
        if (isset($this->admins[$email]) && $this->admins[$email]['password'] === $password) {
            // Create session
            session([
                'admin_logged_in' => true,
                'admin_user' => $this->admins[$email]['name'],
                'admin_email' => $email,
                'admin_role' => $this->admins[$email]['role']
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors(['email' => 'Invalid credentials. Please try again.']);
    }

    public function logout()
    {
        // Clear all admin session data
        session()->forget([
            'admin_logged_in',
            'admin_user',
            'admin_email',
            'admin_role'
        ]);

        return redirect()->route('admin.login')->with('success', 'You have been logged out.');
    }
}