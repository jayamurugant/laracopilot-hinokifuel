<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        
        // Mock user dashboard data
        $dashboardData = [
            'recent_bookings' => [
                ['id' => 1, 'listing' => 'Luxury Downtown Apartment', 'date' => '2024-01-15', 'status' => 'confirmed', 'amount' => 150],
                ['id' => 2, 'listing' => 'Cozy Mountain Cabin', 'date' => '2024-01-20', 'status' => 'pending', 'amount' => 200],
            ],
            'favorite_listings' => [
                ['id' => 1, 'title' => 'Luxury Downtown Apartment', 'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                ['id' => 3, 'title' => 'Professional Photography Session', 'image' => 'https://images.unsplash.com/photo-1554048612-b6a482b224ee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
            ],
            'stats' => [
                'total_bookings' => 12,
                'completed_bookings' => 8,
                'total_spent' => 2450,
                'saved_listings' => 15
            ]
        ];

        return view('user.dashboard', compact('user', 'dashboardData'));
    }

    public function profile()
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $user = session('user');
        $user['name'] = $request->name;
        $user['email'] = $request->email;
        
        session(['user' => $user]);
        
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}