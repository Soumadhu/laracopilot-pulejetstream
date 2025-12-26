<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Check if admin is logged in
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Sample data for dashboard
        $stats = [
            'users' => 1234,
            'revenue' => 45678,
            'projects' => 24,
            'tickets' => 42
        ];

        $recentActivity = [
            [
                'icon' => 'currency-dollar',
                'color' => 'blue',
                'title' => 'Payment received',
                'description' => '$240.00 from John Doe',
                'time' => '2 hours ago'
            ],
            [
                'icon' => 'check-circle',
                'color' => 'green',
                'title' => 'Account verified',
                'description' => 'Sarah Johnson\'s account has been verified',
                'time' => '1 day ago'
            ],
            [
                'icon' => 'document-text',
                'color' => 'purple',
                'title' => 'New project created',
                'description' => 'Marketing Campaign #2023',
                'time' => '2 days ago'
            ]
        ];

        $quickActions = [
            [
                'icon' => 'user-add',
                'color' => 'blue',
                'title' => 'Add New User',
                'action' => '#'
            ],
            [
                'icon' => 'document-add',
                'color' => 'green',
                'title' => 'Create Project',
                'action' => '#'
            ],
            [
                'icon' => 'chart-bar',
                'color' => 'purple',
                'title' => 'View Reports',
                'action' => '#'
            ],
            [
                'icon' => 'support',
                'color' => 'red',
                'title' => 'Support Center',
                'action' => '#'
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recentActivity', 'quickActions'));
    }

    // Add other admin methods here as needed
}