@extends('layouts.app')

@section('title', 'BookingHub - Your Ultimate Booking Platform')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-900 via-purple-900 to-indigo-900 overflow-hidden">
    <div class="absolute inset-0 bg-black/40"></div>
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-teal-500/10 rounded-full blur-3xl animate-pulse delay-500"></div>
    </div>

    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <div class="mb-8">
            <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-6">
                <i class="fas fa-star text-yellow-400 mr-2"></i>
                <span class="text-sm font-medium">Trusted by 10,000+ users worldwide</span>
            </div>
        </div>

        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-purple-100 to-indigo-200 leading-tight">
            Discover Amazing
            <span class="block bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-400">Experiences</span>
        </h1>
        
        <p class="text-xl md:text-2xl mb-8 text-purple-100 max-w-3xl mx-auto leading-relaxed">
            Connect with talented creators and book unforgettable experiences. From luxury accommodations to unique services, find it all in one place.
        </p>

        <!-- Hero CTAs -->
        <div class="flex flex-col sm:flex-row gap-6 justify-center mb-12">
            <a href="{{ route('listings') }}" class="group px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 hover:scale-105">
                <i class="fas fa-search mr-2 group-hover:animate-pulse"></i>
                Explore Listings
            </a>
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                <i class="fas fa-user-plus mr-2"></i>
                Join as Creator
            </a>
        </div>

        <!-- Hero Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto">
            <div class="text-center">
                <div class="text-3xl font-bold text-white mb-2">10K+</div>
                <div class="text-purple-200 text-sm">Happy Users</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white mb-2">500+</div>
                <div class="text-purple-200 text-sm">Creators</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white mb-2">2K+</div>
                <div class="text-purple-200 text-sm">Listings</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white mb-2">50K+</div>
                <div class="text-purple-200 text-sm">Bookings</div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i class="fas fa-chevron-down text-white/60 text-2xl"></i>
    </div>
</section>

<!-- Featured Listings Section -->
<section class="py-20 bg-gradient-to-br from-slate-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full font-medium mb-4">
                <i class="fas fa-fire mr-2"></i>
                Featured Listings
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6">
                Trending <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">Experiences</span>
            </h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Discover the most popular listings chosen by our community of travelers and experience seekers.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($featuredListings as $listing)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 border border-slate-100">
                <div class="relative overflow-hidden">
                    <img src="{{ $listing['image'] }}" alt="{{ $listing['title'] }}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-indigo-600 rounded-full text-sm font-semibold">
                            {{ $listing['category'] }}
                        </span>
                    </div>
                    <div class="absolute top-4 right-4 flex items-center space-x-1 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full">
                        <i class="fas fa-star text-yellow-500 text-sm"></i>
                        <span class="text-slate-800 text-sm font-semibold">{{ $listing['rating'] }}</span>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">
                            {{ $listing['title'] }}
                        </h3>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-indigo-600">${{ $listing['price'] }}</div>
                            <div class="text-sm text-slate-500">per night</div>
                        </div>
                    </div>
                    
                    <p class="text-slate-600 mb-4 line-clamp-2">{{ $listing['description'] }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt text-slate-400"></i>
                            <span class="text-slate-600 text-sm">{{ $listing['location'] }}</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-user text-slate-400 text-sm"></i>
                            <span class="text-slate-600 text-sm">{{ $listing['creator'] }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-xs {{ $i <= floor($listing['rating']) ? '' : 'text-slate-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-slate-500 text-sm">({{ $listing['reviews'] }} reviews)</span>
                        </div>
                        <a href="{{ route('listing.show', $listing['id']) }}" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="{{ route('listings') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                <span>View All Listings</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 rounded-full font-medium mb-4">
                <i class="fas fa-lightbulb mr-2"></i>
                How It Works
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6">
                Simple <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-pink-600">Process</span>
            </h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Get started in just a few steps. Whether you're booking or creating, we've made it simple and secure.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-xl">
                    <i class="fas fa-search text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">1. Discover</h3>
                <p class="text-slate-600 leading-relaxed">
                    Browse through thousands of unique listings from verified creators. Use filters to find exactly what you're looking for.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-xl">
                    <i class="fas fa-calendar-check text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">2. Book</h3>
                <p class="text-slate-600 leading-relaxed">
                    Select your dates, choose your preferences, and book instantly. Our secure payment system supports multiple gateways.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-pink-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-xl">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">3. Enjoy</h3>
                <p class="text-slate-600 leading-relaxed">
                    Experience amazing moments with peace of mind. Rate your experience and help others discover great creators.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- For Creators Section -->
<section class="py-20 bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-6">
                    <i class="fas fa-rocket text-purple-400 mr-2"></i>
                    <span class="font-medium">For Creators</span>
                </div>
                
                <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                    Turn Your Passion Into
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-400">Profit</span>
                </h2>
                
                <p class="text-xl text-purple-100 mb-8 leading-relaxed">
                    Join thousands of creators who are earning by sharing their unique experiences, spaces, and services with our global community.
                </p>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        <span class="text-lg">Easy listing creation with image upload</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        <span class="text-lg">Secure payment processing</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        <span class="text-lg">24/7 customer support</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        <span class="text-lg">Detailed analytics and insights</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        <i class="fas fa-plus mr-2"></i>
                        Start Creating
                    </a>
                    <a href="#" class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white rounded-xl font-semibold hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-play mr-2"></i>
                        Watch Demo
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20">
                    <h3 class="text-2xl font-bold mb-6">Creator Success Stories</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <img src="https://ui-avatars.com/api/?name=Emma+Creator&background=8b5cf6&color=ffffff" alt="Emma" class="w-12 h-12 rounded-full">
                            <div>
                                <h4 class="font-semibold">Emma Creator</h4>
                                <p class="text-purple-200 text-sm mb-2">Photography Services</p>
                                <p class="text-purple-100 text-sm">"Made $5,000 in my first month! The platform is so easy to use."</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <img src="https://ui-avatars.com/api/?name=David+Host&background=f59e0b&color=ffffff" alt="David" class="w-12 h-12 rounded-full">
                            <div>
                                <h4 class="font-semibold">David Host</h4>
                                <p class="text-purple-200 text-sm mb-2">Accommodation Provider</p>
                                <p class="text-purple-100 text-sm">"My mountain cabin is booked solid thanks to BookingHub!"</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <img src="https://ui-avatars.com/api/?name=Lisa+Provider&background=ef4444&color=ffffff" alt="Lisa" class="w-12 h-12 rounded-full">
                            <div>
                                <h4 class="font-semibold">Lisa Provider</h4>
                                <p class="text-purple-200 text-sm mb-2">Wellness Services</p>
                                <p class="text-purple-100 text-sm">"The booking system is seamless and payments are always on time."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust & Safety Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-emerald-100 text-emerald-800 rounded-full font-medium mb-4">
                <i class="fas fa-shield-alt mr-2"></i>
                Trust & Safety
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6">
                Your <span class="bg-clip-text text-transparent bg-gradient-to-r from-emerald-600 to-teal-600">Security</span> First
            </h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                We've built comprehensive safety measures to ensure every booking is secure and every experience is memorable.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Verified Creators</h3>
                <p class="text-slate-600 text-sm">All creators undergo thorough verification process</p>
            </div>

            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-lock text-white text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Secure Payments</h3>
                <p class="text-slate-600 text-sm">Bank-level encryption for all transactions</p>
            </div>

            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-headset text-white text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">24/7 Support</h3>
                <p class="text-slate-600 text-sm">Round-the-clock customer assistance</p>
            </div>

            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-undo text-white text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Refund Policy</h3>
                <p class="text-slate-600 text-sm">Hassle-free cancellation and refunds</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">
            Ready to Start Your Journey?
        </h2>
        <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
            Join our community of creators and travelers. Start booking amazing experiences or create your own listings today.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-indigo-600 hover:bg-indigo-50 rounded-xl font-bold transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                <i class="fas fa-user-plus mr-2"></i>
                Sign Up Now
            </a>
            <a href="{{ route('listings') }}" class="px-8 py-4 bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-xl font-bold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-search mr-2"></i>
                Browse Listings
            </a>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Smooth reveal animations
    $(window).scroll(function() {
        $('.group').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animate-fade-in');
            }
        });
    });

    // Counter animation for stats
    function animateCounter(element, target) {
        var current = 0;
        var increment = target / 100;
        var timer = setInterval(function() {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.text(Math.floor(current) + '+');
        }, 20);
    }

    // Trigger counter animation when stats section is visible
    var statsAnimated = false;
    $(window).scroll(function() {
        if (!statsAnimated) {
            var statsSection = $('.hero-stats');
            if (statsSection.length && $(window).scrollTop() + $(window).height() > statsSection.offset().top) {
                statsAnimated = true;
                // Add counter animations here if needed
            }
        }
    });
});
</script>

<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fadeInUp 0.6s ease-out forwards;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection