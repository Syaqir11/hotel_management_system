@extends('layout.customer')
@section('content')
    <div class="min-h-screen bg-gradient-to-b from-blue-50/30 to-white">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 py-8">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                            Available <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-indigo-300">Rooms</span>
                        </h1>
                        <p class="text-blue-100">
                            {{ count($rooms) }} room{{ count($rooms) !== 1 ? 's' : '' }} available for your selected dates
                        </p>
                    </div>
                    
                    <!-- Search Summary -->
                    @if(request()->has('check_in_date') || request()->has('check_out_date'))
                    <div class="mt-4 md:mt-0">
                        <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2">
                            <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-white text-sm">
                                {{ \Carbon\Carbon::parse(request('check_in_date'))->format('M d') }} - {{ \Carbon\Carbon::parse(request('check_out_date'))->format('M d') }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Filter/View Options -->
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                    
                    
                    
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 py-8">
            <!-- Rooms Grid -->
            @if(count($rooms) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($rooms as $room)
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 room-card animate-fade-in">
                    <!-- Status Badge -->
                    @if($room->status == 'available')
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-gradient-to-r from-emerald-500 to-green-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Available
                        </span>
                    </div>
                    @else
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-gradient-to-r from-red-500 to-pink-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            Occupied
                        </span>
                    </div>
                    @endif

                    <!-- Room Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img 
                            src="{{ 
                                $room->getFirstMediaUrl('image') 
                                ?: $room->room_type->getFirstMediaUrl('image') 
                                ?: asset('images/default-room.jpg') 
                            }}"
                            alt="Room {{ $room->id }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        >
                        
                        <!-- Image Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <!-- Quick Actions -->
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 text-sm font-medium text-gray-800 hover:bg-white transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Quick View
                            </button>
                            <button class="bg-white/90 backdrop-blur-sm rounded-full p-2 text-gray-800 hover:bg-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Room Content -->
                    <div class="p-6">
                        <!-- Room Number & Type -->
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-gray-800 mb-1 group-hover:text-blue-600 transition-colors">
                                Room #{{ $room->id }}
                            </h3>
                            <p class="text-gray-600 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/>
                                </svg>
                                {{ $room->room_type->name }}
                            </p>
                        </div>

                        <!-- Room Details -->
                        <div class="mb-6 space-y-3">
                            <!-- Price -->
                            <div class="flex items-center justify-between">
                                <div class="text-gray-600">Price per night</div>
                                <div class="text-2xl font-bold text-gray-800">
                                    RM {{ number_format($room->price_per_night ?? 0, 2) }}
                                </div>
                            </div>
                            
                            <!-- Occupancy -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                    </svg>
                                    Max Occupancy
                                </div>
                                <div class="font-semibold text-gray-800">{{ $room->max_occupancy }} people</div>
                            </div>
                            
                            <!-- Amenities Preview -->
                            @if($room->room_type->amenities->count() > 0)
                            <div class="pt-3 border-t border-gray-100">
                                <div class="text-sm text-gray-600 mb-2">Includes:</div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($room->room_type->amenities->take(3) as $amenity)
                                    <span class="px-2 py-1 bg-blue-50 text-blue-600 text-xs rounded-lg">
                                        {{ $amenity->name }}
                                    </span>
                                    @endforeach
                                    @if($room->room_type->amenities->count() > 3)
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-lg">
                                        +{{ $room->room_type->amenities->count() - 3 }} more
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Booking Form -->
                        <form 
                            action="{{ route('booking.create') }}" 
                            method="GET"
                            class="mt-4"
                        >
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            <input type="hidden" name="check_in_date" value="{{ request('check_in_date') }}">
                            <input type="hidden" name="check_out_date" value="{{ request('check_out_date') }}">
                            <input type="hidden" name="occupancy" value="{{ request('occupancy') }}">

                            <button 
                                type="submit"
                                class="w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl"
                                {{ $room->status != 'available' ? 'disabled' : '' }}
                            >
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $room->status == 'available' ? 'Book This Room' : 'Currently Unavailable' }}
                                </span>
                                
                            </button>
                            
                            @if($room->status == 'available')
                            <p class="text-center text-xs text-gray-500 mt-2">
                                <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                </svg>
                                Free cancellation available
                            </p>
                            @endif
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Empty State -->
            @else
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">No Rooms Available</h3>
                    <p class="text-gray-600 mb-8">
                        Sorry, we couldn't find any rooms matching your criteria. 
                        Try adjusting your dates or search parameters.
                    </p>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-800 transition shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Home
                    </a>
                </div>
            </div>
            @endif

            <!-- Pagination (if applicable) -->
            @if(method_exists($rooms, 'links'))
            <div class="mt-12">
                {{ $rooms->links() }}
            </div>
            @endif
        </div>

        <!-- CTA Banner -->
        @if(count($rooms) > 0)
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 py-12">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h3 class="text-2xl md:text-3xl font-bold text-white mb-4">
                    Need help choosing?
                </h3>
                <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                    Our customer service team is available 24/7 to help you find the perfect room.
                </p>
                <a href="tel:+18001234567" 
                   class="inline-flex items-center px-8 py-3 bg-white text-blue-600 font-bold rounded-xl hover:bg-blue-50 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                    Call Now: 1-800-123-4567
                </a>
            </div>
        </div>
        @endif
    </div>

    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounceRight {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(5px); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-bounce-right {
            animation: bounceRight 1s infinite;
        }
        
        /* Room card hover effects */
        .room-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .room-card:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Custom scrollbar */
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .grid-cols-3 {
                grid-template-columns: 1fr;
            }
        }
        
        /* Disabled button styling */
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%) !important;
        }
        
        /* Card stagger animation */
        .room-card:nth-child(1) { animation-delay: 0.1s; }
        .room-card:nth-child(2) { animation-delay: 0.2s; }
        .room-card:nth-child(3) { animation-delay: 0.3s; }
        .room-card:nth-child(4) { animation-delay: 0.4s; }
        .room-card:nth-child(5) { animation-delay: 0.5s; }
        .room-card:nth-child(6) { animation-delay: 0.6s; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add scroll animations to room cards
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
            
            // Observe all room cards
            document.querySelectorAll('.room-card').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
                card.style.transitionDelay = (index * 0.1) + 's';
                observer.observe(card);
            });
            
            // Add favorite functionality
            document.querySelectorAll('.room-card button[type="button"]').forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('svg');
                    if (icon) {
                        icon.classList.toggle('fill-red-500');
                        icon.classList.toggle('text-red-500');
                    }
                });
            });
            
            // Add quick view functionality
            document.querySelectorAll('.room-card [data-action="quick-view"]').forEach(button => {
                button.addEventListener('click', function() {
                    const roomId = this.dataset.roomId;
                    // Implement quick view modal here
                    console.log('Quick view for room:', roomId);
                });
            });
            
            // Update booking button text based on room status
            document.querySelectorAll('form button[type="submit"]').forEach(button => {
                if (button.disabled) {
                    button.style.cursor = 'not-allowed';
                    button.title = 'This room is currently unavailable';
                }
            });
        });
    </script>
@endsection