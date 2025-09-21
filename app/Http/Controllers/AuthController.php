<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        // Static user data with roles
        $users = [
            // EndUsers
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'password' => 'password123', 'role' => 'EndUser', 'avatar' => 'https://ui-avatars.com/api/?name=John+Doe&background=6366f1&color=ffffff'],
            ['id' => 2, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'password' => 'password123', 'role' => 'EndUser', 'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Wilson&background=06b6d4&color=ffffff'],
            ['id' => 3, 'name' => 'Mike Johnson', 'email' => 'mike@example.com', 'password' => 'password123', 'role' => 'EndUser', 'avatar' => 'https://ui-avatars.com/api/?name=Mike+Johnson&background=10b981&color=ffffff'],
            
            // Creators
            ['id' => 4, 'name' => 'Emma Creator', 'email' => 'emma@creator.com', 'password' => 'creator123', 'role' => 'Creator', 'avatar' => 'https://ui-avatars.com/api/?name=Emma+Creator&background=8b5cf6&color=ffffff'],
            ['id' => 5, 'name' => 'David Host', 'email' => 'david@creator.com', 'password' => 'creator123', 'role' => 'Creator', 'avatar' => 'https://ui-avatars.com/api/?name=David+Host&background=f59e0b&color=ffffff'],
            ['id' => 6, 'name' => 'Lisa Provider', 'email' => 'lisa@creator.com', 'password' => 'creator123', 'role' => 'Creator', 'avatar' => 'https://ui-avatars.com/api/?name=Lisa+Provider&background=ef4444&color=ffffff'],
        ];

        $user = collect($users)->first(function ($user) use ($credentials) {
            return $user['email'] === $credentials['email'] && $user['password'] === $credentials['password'];
        });

        if ($user) {
            session([
                'user_logged_in' => true,
                'user' => $user
            ]);

            // Redirect based on role
            switch ($user['role']) {
                case 'Creator':
                    return redirect()->route('creator.listings');
                case 'EndUser':
                default:
                    return redirect()->route('dashboard');
            }
        }

        return redirect()->route('login')->with('error', 'Invalid credentials');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Simulate registration
        $newUser = [
            'id' => rand(100, 999),
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role ?? 'EndUser',
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=6366f1&color=ffffff'
        ];

        session([
            'user_logged_in' => true,
            'user' => $newUser
        ]);

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }

    public function logout()
    {
        session()->forget(['user_logged_in', 'user']);
        return redirect()->route('home');
    }
}