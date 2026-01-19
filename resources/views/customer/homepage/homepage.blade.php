@extends('layout.customer')
@section('content')
    <div class=" bg-gradient-to-b from-blue-50/30 to-white">
        <!-- Hero Section with Search -->
        <div class="relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-indigo-500/5"></div>
            
            <!-- Main Container -->
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-12">
                <!-- Welcome Message -->
                <div class="text-center mb-10">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-3">
                        Find Your Perfect <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-700">Stay</span>
                    </h1>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Discover comfortable rooms, amazing amenities, and unforgettable experiences.
                    </p>
                </div>

                <!-- Search/Filter Bar -->
                <div class="mb-16">
                    <x-filterbar />
                </div>
            </div>
        </div>

        <!-- Popular Rooms Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">
                    Featured <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-700">Rooms</span>
                </h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Explore our most popular and highly recommended rooms for an exceptional stay experience.
                </p>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Featured Rooms Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Featured Room -->
                @if($featuredRooms)
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                            ⭐ Featured
                        </span>
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $featuredRooms->room_type->getFirstMediaUrl('image') }}" 
                             alt="{{ $featuredRooms->room_type->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Quick View Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 transform group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Title & Description -->
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">
                            {{ $featuredRooms->room_type->name }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            {{ $featuredRooms->featured_reason ?? 'Most booked this month' }}
                        </p>
                        
                        <!-- Price -->
                        <div class="mb-6">
                            <div class="flex items-baseline">
                                <span class="text-2xl font-bold text-gray-800">RM {{ number_format($featuredRooms->price_per_night, 2) }}</span>
                                <span class="text-gray-500 ml-2">/ night</span>
                            </div>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Free cancellation • Breakfast included</span>
                            </div>
                        </div>
                        
                        <!-- Booking Button -->
                        <form action="{{ route('booking.create') }}" method="GET">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $featuredRooms->id }}">
                            <button type="submit" 
                                    class="w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Book Featured Room
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Best Value Room -->
                @if($bestValueRoom)
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-gradient-to-r from-emerald-500 to-green-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                            💎 Best Value
                        </span>
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $bestValueRoom->getFirstMediaUrl('image') }}" 
                             alt="{{ $bestValueRoom->room_type->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Quick View Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 transform group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Title & Description -->
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">
                            {{ $bestValueRoom->room_type->name }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            Best price for comfort and quality
                        </p>
                        
                        <!-- Price -->
                        <div class="mb-6">
                            <div class="flex items-baseline">
                                <span class="text-2xl font-bold text-gray-800">RM {{ number_format($bestValueRoom->price_per_night, 2) }}</span>
                                <span class="text-gray-500 ml-2">/ night</span>
                            </div>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Great value • High ratings</span>
                            </div>
                        </div>
                        
                        <!-- Booking Button -->
                        <form action="{{ route('booking.create') }}" method="GET">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $bestValueRoom->id }}">
                            <button type="submit" 
                                    class="w-full group relative bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Book Best Value
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Premium Room -->
                @if($premiumRoom)
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                            👑 Premium
                        </span>
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $premiumRoom->room?->getFirstMediaUrl('image') ?: asset('images/default-room.jpg') }}" 
                             alt="{{ $premiumRoom->room_type->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Quick View Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 transform group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Title & Description -->
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">
                            {{ $premiumRoom->room_type->name }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            Premium spacious option with luxury amenities
                        </p>
                        
                        <!-- Price -->
                        <div class="mb-6">
                            <div class="flex items-baseline">
                                <span class="text-2xl font-bold text-gray-800">From RM {{ number_format($premiumRoom->price_per_night, 2) }}</span>
                                <span class="text-gray-500 ml-2">/ night</span>
                            </div>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Luxury • VIP services • Premium view</span>
                            </div>
                        </div>
                        
                        <!-- Booking Button -->
                        <form action="{{ route('booking.create') }}" method="GET">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $premiumRoom->id }}">
                            <button type="submit" 
                                    class="w-full group relative bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Book Premium
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            <!-- CTA Section -->
            <div class="mt-16 text-center">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 md:p-12 border border-blue-100">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                        Ready for an Unforgettable Stay?
                    </h3>
                    <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                        Explore all our rooms and find the perfect match for your travel needs.
                    </p>
                    <a href="{{ route('room_types.index') }}" 
                       class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <span>Browse All Rooms</span>
                        <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-gradient-to-b from-white to-blue-50/30 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">
                        Why Choose <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-700">Us</span>
                    </h2>
                    <p class="text-gray-600 text-lg">Experience the difference with our exceptional services</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Round-the-clock assistance for all your needs</p>
                    </div>
                    
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Best Price Guarantee</h3>
                        <p class="text-gray-600">Find a lower price? We'll match it!</p>
                    </div>
                    
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Flexible Payment</h3>
                        <p class="text-gray-600">Multiple payment options for your convenience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Gradient text utility */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Line clamp utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Smooth scrollbar */
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        /* Card hover effects */
        .room-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .room-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Image zoom effect */
        .room-image {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .grid-cols-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to room cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe room cards
            document.querySelectorAll('.room-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
                observer.observe(card);
            });
            
            // Add hover effect to booking buttons
            document.querySelectorAll('form button[type="submit"]').forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.classList.add('shadow-2xl');
                });
                
                button.addEventListener('mouseleave', function() {
                    this.classList.remove('shadow-2xl');
                });
            });
        });
    </script>
@endsection