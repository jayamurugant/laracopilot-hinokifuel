<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function show($listing_id)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $listing = [
            'id' => $listing_id,
            'title' => 'Luxury Downtown Apartment',
            'price' => 150,
            'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'location' => 'Downtown, City Center',
            'max_guests' => 4
        ];

        return view('bookings.show', compact('listing'));
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        // Simulate booking creation
        $booking = [
            'id' => rand(1000, 9999),
            'listing_id' => $request->listing_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_amount' => $request->total_amount,
            'payment_method' => $request->payment_method
        ];

        session(['pending_booking' => $booking]);

        if ($request->payment_method === 'razorpay') {
            return redirect()->route('payment.razorpay');
        } else {
            return redirect()->route('payment.stripe');
        }
    }

    public function index()
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $bookings = [
            [
                'id' => 1,
                'listing' => 'Luxury Downtown Apartment',
                'check_in' => '2024-01-15',
                'check_out' => '2024-01-17',
                'guests' => 2,
                'amount' => 300,
                'status' => 'confirmed',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
            ],
            [
                'id' => 2,
                'listing' => 'Cozy Mountain Cabin',
                'check_in' => '2024-01-20',
                'check_out' => '2024-01-23',
                'guests' => 4,
                'amount' => 600,
                'status' => 'pending',
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
            ]
        ];

        return view('bookings.index', compact('bookings'));
    }

    public function cancel($id)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        return redirect()->route('bookings')->with('success', 'Booking cancelled successfully!');
    }
}