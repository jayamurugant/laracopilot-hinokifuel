<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        // Static admin credentials
        $admins = [
            ['id' => 1, 'name' => 'Super Admin', 'email' => 'admin@platform.com', 'password' => 'admin123', 'role' => 'SuperAdmin'],
            ['id' => 2, 'name' => 'Platform Manager', 'email' => 'manager@platform.com', 'password' => 'manager123', 'role' => 'SuperAdmin'],
        ];

        $admin = collect($admins)->first(function ($admin) use ($credentials) {
            return $admin['email'] === $credentials['email'] && $admin['password'] === $credentials['password'];
        });

        if ($admin) {
            session([
                'admin_logged_in' => true,
                'admin_user' => $admin
            ]);
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login')->with('error', 'Invalid credentials');
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_users' => 1247,
            'total_creators' => 89,
            'total_listings' => 456,
            'total_bookings' => 2891,
            'total_revenue' => 125680,
            'pending_bookings' => 23,
            'active_listings' => 423,
            'this_month_revenue' => 18750
        ];

        $recentActivity = [
            ['type' => 'booking', 'user' => 'John Doe', 'listing' => 'Luxury Downtown Apartment', 'amount' => 150, 'time' => '2 minutes ago'],
            ['type' => 'listing', 'user' => 'Emma Creator', 'listing' => 'New Beach House', 'amount' => 0, 'time' => '15 minutes ago'],
            ['type' => 'payment', 'user' => 'Sarah Wilson', 'listing' => 'Mountain Cabin', 'amount' => 200, 'time' => '1 hour ago'],
            ['type' => 'user', 'user' => 'Mike Johnson', 'listing' => 'New Registration', 'amount' => 0, 'time' => '2 hours ago'],
        ];

        $topListings = [
            ['title' => 'Luxury Downtown Apartment', 'bookings' => 45, 'revenue' => 6750],
            ['title' => 'Beachfront Villa', 'bookings' => 32, 'revenue' => 14400],
            ['title' => 'Mountain Cabin', 'bookings' => 28, 'revenue' => 5600],
        ];

        return view('admin.dashboard', compact('stats', 'recentActivity', 'topListings'));
    }

    public function users()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'EndUser', 'status' => 'active', 'joined' => '2024-01-10', 'bookings' => 5, 'spent' => 750],
            ['id' => 2, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'role' => 'EndUser', 'status' => 'active', 'joined' => '2024-01-08', 'bookings' => 3, 'spent' => 450],
            ['id' => 3, 'name' => 'Mike Johnson', 'email' => 'mike@example.com', 'role' => 'EndUser', 'status' => 'active', 'joined' => '2024-01-12', 'bookings' => 2, 'spent' => 300],
            ['id' => 4, 'name' => 'Emma Creator', 'email' => 'emma@creator.com', 'role' => 'Creator', 'status' => 'active', 'joined' => '2023-12-15', 'listings' => 8, 'revenue' => 2400],
            ['id' => 5, 'name' => 'David Host', 'email' => 'david@creator.com', 'role' => 'Creator', 'status' => 'active', 'joined' => '2023-12-20', 'listings' => 6, 'revenue' => 1800],
            ['id' => 6, 'name' => 'Lisa Provider', 'email' => 'lisa@creator.com', 'role' => 'Creator', 'status' => 'active', 'joined' => '2024-01-05', 'listings' => 4, 'revenue' => 1200],
        ];

        $userStats = [
            'total_users' => count($users),
            'end_users' => count(array_filter($users, fn($u) => $u['role'] === 'EndUser')),
            'creators' => count(array_filter($users, fn($u) => $u['role'] === 'Creator')),
            'active_users' => count(array_filter($users, fn($u) => $u['status'] === 'active'))
        ];

        return view('admin.users', compact('users', 'userStats'));
    }

    public function listings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $listings = [
            ['id' => 1, 'title' => 'Luxury Downtown Apartment', 'creator' => 'Emma Creator', 'category' => 'Accommodation', 'price' => 150, 'status' => 'active', 'bookings' => 12, 'revenue' => 1800],
            ['id' => 2, 'title' => 'Cozy Mountain Cabin', 'creator' => 'David Host', 'category' => 'Accommodation', 'price' => 200, 'status' => 'active', 'bookings' => 8, 'revenue' => 1600],
            ['id' => 3, 'title' => 'Professional Photography', 'creator' => 'Lisa Provider', 'category' => 'Service', 'price' => 300, 'status' => 'active', 'bookings' => 15, 'revenue' => 4500],
            ['id' => 4, 'title' => 'Beachfront Villa', 'creator' => 'Emma Creator', 'category' => 'Accommodation', 'price' => 450, 'status' => 'active', 'bookings' => 6, 'revenue' => 2700],
            ['id' => 5, 'title' => 'Cooking Class', 'creator' => 'David Host', 'category' => 'Experience', 'price' => 120, 'status' => 'pending', 'bookings' => 0, 'revenue' => 0],
            ['id' => 6, 'title' => 'Spa Retreat', 'creator' => 'Lisa Provider', 'category' => 'Wellness', 'price' => 250, 'status' => 'active', 'bookings' => 9, 'revenue' => 2250],
        ];

        $listingStats = [
            'total_listings' => count($listings),
            'active_listings' => count(array_filter($listings, fn($l) => $l['status'] === 'active')),
            'pending_listings' => count(array_filter($listings, fn($l) => $l['status'] === 'pending')),
            'total_revenue' => array_sum(array_column($listings, 'revenue'))
        ];

        return view('admin.listings', compact('listings', 'listingStats'));
    }

    public function bookings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $bookings = [
            ['id' => 1, 'user' => 'John Doe', 'listing' => 'Luxury Downtown Apartment', 'creator' => 'Emma Creator', 'amount' => 300, 'status' => 'confirmed', 'date' => '2024-01-15', 'payment' => 'razorpay'],
            ['id' => 2, 'user' => 'Sarah Wilson', 'listing' => 'Mountain Cabin', 'creator' => 'David Host', 'amount' => 400, 'status' => 'completed', 'date' => '2024-01-12', 'payment' => 'stripe'],
            ['id' => 3, 'user' => 'Mike Johnson', 'listing' => 'Photography Session', 'creator' => 'Lisa Provider', 'amount' => 300, 'status' => 'pending', 'date' => '2024-01-18', 'payment' => 'razorpay'],
            ['id' => 4, 'user' => 'John Doe', 'listing' => 'Beachfront Villa', 'creator' => 'Emma Creator', 'amount' => 900, 'status' => 'confirmed', 'date' => '2024-01-20', 'payment' => 'stripe'],
            ['id' => 5, 'user' => 'Sarah Wilson', 'listing' => 'Spa Retreat', 'creator' => 'Lisa Provider', 'amount' => 250, 'status' => 'cancelled', 'date' => '2024-01-14', 'payment' => 'razorpay'],
        ];

        $bookingStats = [
            'total_bookings' => count($bookings),
            'confirmed_bookings' => count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed')),
            'pending_bookings' => count(array_filter($bookings, fn($b) => $b['status'] === 'pending')),
            'total_revenue' => array_sum(array_filter(array_column($bookings, 'amount'), fn($b, $k) => $bookings[$k]['status'] !== 'cancelled', ARRAY_FILTER_USE_BOTH))
        ];

        return view('admin.bookings', compact('bookings', 'bookingStats'));
    }

    public function payments()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $payments = [
            ['id' => 1, 'booking_id' => 1, 'user' => 'John Doe', 'amount' => 300, 'gateway' => 'Razorpay', 'status' => 'completed', 'date' => '2024-01-15', 'transaction_id' => 'rzp_1234567890'],
            ['id' => 2, 'booking_id' => 2, 'user' => 'Sarah Wilson', 'amount' => 400, 'gateway' => 'Stripe', 'status' => 'completed', 'date' => '2024-01-12', 'transaction_id' => 'pi_1234567890'],
            ['id' => 3, 'booking_id' => 3, 'user' => 'Mike Johnson', 'amount' => 300, 'gateway' => 'Razorpay', 'status' => 'pending', 'date' => '2024-01-18', 'transaction_id' => 'rzp_0987654321'],
            ['id' => 4, 'booking_id' => 4, 'user' => 'John Doe', 'amount' => 900, 'gateway' => 'Stripe', 'status' => 'completed', 'date' => '2024-01-20', 'transaction_id' => 'pi_0987654321'],
            ['id' => 5, 'booking_id' => 5, 'user' => 'Sarah Wilson', 'amount' => 250, 'gateway' => 'Razorpay', 'status' => 'refunded', 'date' => '2024-01-14', 'transaction_id' => 'rzp_1122334455'],
        ];

        $paymentStats = [
            'total_payments' => count($payments),
            'completed_payments' => count(array_filter($payments, fn($p) => $p['status'] === 'completed')),
            'pending_payments' => count(array_filter($payments, fn($p) => $p['status'] === 'pending')),
            'total_amount' => array_sum(array_filter(array_column($payments, 'amount'), fn($p, $k) => $payments[$k]['status'] === 'completed', ARRAY_FILTER_USE_BOTH)),
            'razorpay_amount' => array_sum(array_filter(array_column($payments, 'amount'), fn($p, $k) => $payments[$k]['gateway'] === 'Razorpay' && $payments[$k]['status'] === 'completed', ARRAY_FILTER_USE_BOTH)),
            'stripe_amount' => array_sum(array_filter(array_column($payments, 'amount'), fn($p, $k) => $payments[$k]['gateway'] === 'Stripe' && $payments[$k]['status'] === 'completed', ARRAY_FILTER_USE_BOTH))
        ];

        return view('admin.payments', compact('payments', 'paymentStats'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.settings');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}