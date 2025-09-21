<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        $listings = [
            [
                'id' => 1,
                'title' => 'Luxury Downtown Apartment',
                'description' => 'Beautiful 2-bedroom apartment in the heart of the city',
                'price' => 150,
                'status' => 'active',
                'bookings' => 12,
                'revenue' => 1800,
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
            ],
            [
                'id' => 4,
                'title' => 'Beachfront Villa Experience',
                'description' => 'Exclusive villa with private beach access',
                'price' => 450,
                'status' => 'active',
                'bookings' => 8,
                'revenue' => 3600,
                'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
            ],
        ];

        $stats = [
            'total_listings' => 2,
            'active_listings' => 2,
            'total_bookings' => 20,
            'total_revenue' => 5400
        ];

        return view('creator.listings.index', compact('listings', 'stats'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        return view('creator.listings.create');
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        // Simulate storing listing
        return redirect()->route('creator.listings')->with('success', 'Listing created successfully!');
    }

    public function show($id)
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        $listing = [
            'id' => $id,
            'title' => 'Luxury Downtown Apartment',
            'description' => 'Beautiful 2-bedroom apartment in the heart of the city',
            'price' => 150,
            'status' => 'active',
            'bookings' => 12,
            'revenue' => 1800,
            'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'recent_bookings' => [
                ['id' => 1, 'user' => 'John Doe', 'date' => '2024-01-15', 'amount' => 150, 'status' => 'confirmed'],
                ['id' => 2, 'user' => 'Sarah Wilson', 'date' => '2024-01-18', 'amount' => 150, 'status' => 'completed'],
            ]
        ];

        return view('creator.listings.show', compact('listing'));
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        $listing = [
            'id' => $id,
            'title' => 'Luxury Downtown Apartment',
            'description' => 'Beautiful 2-bedroom apartment in the heart of the city with modern amenities',
            'price' => 150,
            'location' => 'Downtown, City Center',
            'category' => 'Accommodation',
            'max_guests' => 4,
            'bedrooms' => 2,
            'bathrooms' => 2,
            'amenities' => ['WiFi', 'Kitchen', 'Parking', 'AC']
        ];

        return view('creator.listings.edit', compact('listing'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user')['role'] !== 'Creator') {
            return redirect()->route('login');
        }

        // Simulate updating listing
        return redirect()->route('creator.listings.show', $id)->with('success', 'Listing updated successfully!');
    }
}