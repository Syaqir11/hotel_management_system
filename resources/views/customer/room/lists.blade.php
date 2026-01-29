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
                            <i class="fas fa-calendar-alt text-white mr-2"></i>
                            <span class="text-white text-sm">
                                {{ \Carbon\Carbon::parse(request('check_in_date'))->format('M d') }} - {{ \Carbon\Carbon::parse(request('check_out_date'))->format('M d') }}
                            </span>
                        </div>
                    </div>
                    @endif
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
                    
                    @if($room->status->value == 'available')
                    <div class="absolute top-4 right-4 z-10">
                        <span class="{{ $room->status_color }} text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center">
                            <i class="fas fa-check-circle mr-1 text-sm"></i>
                            Available
                        </span>
                    </div>
                    @else
                    <div class="absolute top-4 right-4 z-10">
                        <span class="{{ $room->status_color }} text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center">
                            <i class="fas fa-times-circle mr-1 text-sm"></i>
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
                                <i class="fas fa-eye mr-1"></i>
                                Quick View
                            </button>
                            <button class="bg-white/90 backdrop-blur-sm rounded-full p-2 text-gray-800 hover:bg-white transition">
                                <i class="far fa-heart"></i>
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
                                <i class="fas fa-tag text-blue-500 mr-2"></i>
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
                                    <i class="fas fa-users mr-2"></i>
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
                            <input type="hidden" name="max_occupancy" value="{{ $room->max_occupancy }}">
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            <input type="hidden" name="check_in_date" value="{{ request('check_in_date') }}">
                            <input type="hidden" name="check_out_date" value="{{ request('check_out_date') }}">
                            <input type="hidden" name="occupancy" value="{{ request('occupancy') }}">

                            <button 
                                type="submit"
                                class="w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl"
                                {{ $room->status->value != 'available' ? 'disabled' : '' }}
                            >
                                <span class="flex items-center justify-center">
                                    <i class="fas fa-check-circle mr-2 transition-transform group-hover:scale-110"></i>
                                    {{ $room->status->value == 'available' ? 'Book This Room' : 'Currently Unavailable' }}
                                </span>
                            </button>
                            
                            @if($room->status == 'available')
                            <p class="text-center text-xs text-gray-500 mt-2">
                                <i class="fas fa-fire text-orange-500 mr-1"></i>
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
                        <i class="fas fa-door-closed text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">No Rooms Available</h3>
                    <p class="text-gray-600 mb-8">
                        Sorry, we couldn't find any rooms matching your criteria. 
                        Try adjusting your dates or search parameters.
                    </p>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-800 transition shadow-lg hover:shadow-xl">
                        <i class="fas fa-arrow-left mr-2"></i>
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
                    <i class="fas fa-phone-alt mr-2"></i>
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
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('far');
                        icon.classList.toggle('fas');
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