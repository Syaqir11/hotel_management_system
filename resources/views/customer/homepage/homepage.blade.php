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
                            <i class="fas fa-star mr-2"></i> Featured
                        </span>
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $featuredRooms->getFirstMediaUrl('image') }}" 
                             alt="{{ $featuredRooms->room_type->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Quick View Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 transform group-hover:scale-110 transition-transform">
                                <i class="fas fa-eye text-blue-600 text-xl"></i>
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
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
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
                                    <i class="fas fa-check-circle mr-2 transition-transform group-hover:scale-110"></i>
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
                            <i class="fas fa-gem mr-2"></i> Best Value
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
                                <i class="fas fa-certificate text-green-600 text-xl"></i>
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
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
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
                                    <i class="fas fa-tag mr-2 transition-transform group-hover:scale-110"></i>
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
                            <i class="fas fa-crown mr-2"></i> Premium
                        </span>
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $premiumRoom->getFirstMediaUrl('image') }}" 
                             alt="{{ $premiumRoom->room_type->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Quick View Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-white/90 backdrop-blur-sm rounded-full p-3 transform group-hover:scale-110 transition-transform">
                                <i class="fas fa-sparkles text-purple-600 text-xl"></i>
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
                                <i class="fas fa-check-circle text-purple-500 mr-2"></i>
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
                                    <i class="fas fa-shield-alt mr-2 transition-transform group-hover:scale-110"></i>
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
                       class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 group">
                        <span>Browse All Rooms</span>
                        <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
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
                            <i class="fas fa-headset text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Round-the-clock assistance for all your needs</p>
                    </div>
                    
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-tags text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Best Price Guarantee</h3>
                        <p class="text-gray-600">Find a lower price? We'll match it!</p>
                    </div>
                    
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-credit-card text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Flexible Payment</h3>
                        <p class="text-gray-600">Multiple payment options for your convenience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
            document.querySelectorAll('.group.relative.bg-white.rounded-2xl').forEach(card => {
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