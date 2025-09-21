<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredListings = [
            [
                'id' => 1,
                'title' => 'Luxury Downtown Apartment',
                'description' => 'Beautiful 2-bedroom apartment in the heart of the city',
                'price' => 150,
                'location' => 'Downtown, City Center',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.8,
                'reviews' => 124,
                'creator' => 'Emma Creator',
                'category' => 'Accommodation'
            ],
            [
                'id' => 2,
                'title' => 'Cozy Mountain Cabin',
                'description' => 'Perfect retreat in the mountains with stunning views',
                'price' => 200,
                'location' => 'Mountain View, Nature Reserve',
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.9,
                'reviews' => 89,
                'creator' => 'David Host',
                'category' => 'Accommodation'
            ],
            [
                'id' => 3,
                'title' => 'Professional Photography Session',
                'description' => 'High-quality photography for your special moments',
                'price' => 300,
                'location' => 'Studio & Outdoor Locations',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482b224ee?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 5.0,
                'reviews' => 67,
                'creator' => 'Lisa Provider',
                'category' => 'Service'
            ],
            [
                'id' => 4,
                'title' => 'Beachfront Villa Experience',
                'description' => 'Exclusive villa with private beach access',
                'price' => 450,
                'location' => 'Coastal Paradise, Beach Resort',
                'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.7,
                'reviews' => 156,
                'creator' => 'Emma Creator',
                'category' => 'Accommodation'
            ],
            [
                'id' => 5,
                'title' => 'Gourmet Cooking Class',
                'description' => 'Learn to cook like a professional chef',
                'price' => 120,
                'location' => 'Culinary Studio, Kitchen Lab',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.6,
                'reviews' => 93,
                'creator' => 'David Host',
                'category' => 'Experience'
            ],
            [
                'id' => 6,
                'title' => 'Wellness Spa Retreat',
                'description' => 'Rejuvenating spa experience with premium treatments',
                'price' => 250,
                'location' => 'Wellness Center, Spa Resort',
                'image' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.8,
                'reviews' => 112,
                'creator' => 'Lisa Provider',
                'category' => 'Wellness'
            ]
        ];

        return view('welcome', compact('featuredListings'));
    }

    public function listings()
    {
        $listings = [
            [
                'id' => 1,
                'title' => 'Luxury Downtown Apartment',
                'description' => 'Beautiful 2-bedroom apartment in the heart of the city with modern amenities',
                'price' => 150,
                'location' => 'Downtown, City Center',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.8,
                'reviews' => 124,
                'creator' => 'Emma Creator',
                'category' => 'Accommodation',
                'amenities' => ['WiFi', 'Kitchen', 'Parking', 'AC']
            ],
            [
                'id' => 2,
                'title' => 'Cozy Mountain Cabin',
                'description' => 'Perfect retreat in the mountains with stunning views and fireplace',
                'price' => 200,
                'location' => 'Mountain View, Nature Reserve',
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.9,
                'reviews' => 89,
                'creator' => 'David Host',
                'category' => 'Accommodation',
                'amenities' => ['Fireplace', 'Mountain View', 'Hiking', 'Pet Friendly']
            ],
            [
                'id' => 3,
                'title' => 'Professional Photography Session',
                'description' => 'High-quality photography for your special moments with professional equipment',
                'price' => 300,
                'location' => 'Studio & Outdoor Locations',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482b224ee?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 5.0,
                'reviews' => 67,
                'creator' => 'Lisa Provider',
                'category' => 'Service',
                'amenities' => ['Professional Equipment', 'Editing', 'Multiple Locations', 'Quick Delivery']
            ],
            [
                'id' => 4,
                'title' => 'Beachfront Villa Experience',
                'description' => 'Exclusive villa with private beach access and luxury amenities',
                'price' => 450,
                'location' => 'Coastal Paradise, Beach Resort',
                'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.7,
                'reviews' => 156,
                'creator' => 'Emma Creator',
                'category' => 'Accommodation',
                'amenities' => ['Private Beach', 'Pool', 'Chef Service', 'Spa']
            ],
            [
                'id' => 5,
                'title' => 'Gourmet Cooking Class',
                'description' => 'Learn to cook like a professional chef with hands-on experience',
                'price' => 120,
                'location' => 'Culinary Studio, Kitchen Lab',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.6,
                'reviews' => 93,
                'creator' => 'David Host',
                'category' => 'Experience',
                'amenities' => ['Professional Kitchen', 'Ingredients Included', 'Recipe Book', 'Wine Pairing']
            ],
            [
                'id' => 6,
                'title' => 'Wellness Spa Retreat',
                'description' => 'Rejuvenating spa experience with premium treatments and relaxation',
                'price' => 250,
                'location' => 'Wellness Center, Spa Resort',
                'image' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.8,
                'reviews' => 112,
                'creator' => 'Lisa Provider',
                'category' => 'Wellness',
                'amenities' => ['Massage', 'Sauna', 'Meditation', 'Healthy Meals']
            ],
            [
                'id' => 7,
                'title' => 'Adventure Hiking Experience',
                'description' => 'Guided hiking tour through scenic mountain trails',
                'price' => 80,
                'location' => 'National Park, Mountain Trails',
                'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.5,
                'reviews' => 78,
                'creator' => 'David Host',
                'category' => 'Adventure',
                'amenities' => ['Professional Guide', 'Safety Equipment', 'Lunch Included', 'Photography']
            ],
            [
                'id' => 8,
                'title' => 'Art Workshop Session',
                'description' => 'Creative art workshop for all skill levels with professional instruction',
                'price' => 90,
                'location' => 'Art Studio, Creative Space',
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'rating' => 4.7,
                'reviews' => 45,
                'creator' => 'Lisa Provider',
                'category' => 'Creative',
                'amenities' => ['Art Supplies', 'Professional Instruction', 'Take Home Artwork', 'Refreshments']
            ]
        ];

        return view('listings.index', compact('listings'));
    }

    public function showListing($id)
    {
        $listings = [
            1 => [
                'id' => 1,
                'title' => 'Luxury Downtown Apartment',
                'description' => 'Beautiful 2-bedroom apartment in the heart of the city with modern amenities and stunning city views. This luxury apartment features high-end finishes, a fully equipped kitchen, and access to building amenities including a fitness center and rooftop terrace.',
                'price' => 150,
                'location' => 'Downtown, City Center',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                ],
                'rating' => 4.8,
                'reviews' => 124,
                'creator' => 'Emma Creator',
                'creator_avatar' => 'https://ui-avatars.com/api/?name=Emma+Creator&background=8b5cf6&color=ffffff',
                'category' => 'Accommodation',
                'amenities' => ['WiFi', 'Kitchen', 'Parking', 'AC', 'City View', 'Fitness Center'],
                'max_guests' => 4,
                'bedrooms' => 2,
                'bathrooms' => 2
            ],
            2 => [
                'id' => 2,
                'title' => 'Cozy Mountain Cabin',
                'description' => 'Perfect retreat in the mountains with stunning views and fireplace. Escape to this charming cabin surrounded by nature, featuring a cozy fireplace, full kitchen, and outdoor deck with mountain views.',
                'price' => 200,
                'location' => 'Mountain View, Nature Reserve',
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                ],
                'rating' => 4.9,
                'reviews' => 89,
                'creator' => 'David Host',
                'creator_avatar' => 'https://ui-avatars.com/api/?name=David+Host&background=f59e0b&color=ffffff',
                'category' => 'Accommodation',
                'amenities' => ['Fireplace', 'Mountain View', 'Hiking', 'Pet Friendly', 'Kitchen', 'Deck'],
                'max_guests' => 6,
                'bedrooms' => 3,
                'bathrooms' => 2
            ]
        ];

        $listing = $listings[$id] ?? null;

        if (!$listing) {
            abort(404);
        }

        return view('listings.show', compact('listing'));
    }
}