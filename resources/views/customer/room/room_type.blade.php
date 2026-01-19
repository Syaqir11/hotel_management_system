@extends('layout.customer')
@section('content')
<div class="bg-gradient-to-b from-blue-50/30 to-white">
    <!-- Filter Bar -->
    <x-filterbar />
    
    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-3">
                Explore Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-700">Room Types</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Discover the perfect accommodation for your stay. Each room type offers unique features and amenities.
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-600 mx-auto mt-6 rounded-full"></div>
        </div>

        <!-- Room Types Counter -->
        <div class="flex items-center justify-center mb-10">
            <div class="bg-white rounded-2xl shadow-lg px-6 py-3 inline-flex items-center">
                <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                </svg>
                <span class="text-gray-800 font-medium">{{ count($rooms) }} Room Types Available</span>
            </div>
        </div>

        <!-- Carousel Container -->
        <div class="relative group">
            <!-- Navigation Buttons -->
            <button class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all opacity-0 group-hover:opacity-100 hover:scale-110 hidden md:block"
                    onclick="scrollCarousel('left')">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            
            <button class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all opacity-0 group-hover:opacity-100 hover:scale-110 hidden md:block"
                    onclick="scrollCarousel('right')">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Carousel -->
            <div id="roomCarousel" class="flex gap-8 overflow-x-auto snap-x snap-mandatory pb-8 scrollbar-hide scroll-smooth px-4">
                @foreach ($rooms as $index => $room)
                <div class="min-w-[420px] md:min-w-[450px] snap-start">
                    <div class="group/card relative bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                        <!-- Ribbon Badge -->
                        @if($loop->first)
                        <div class="absolute top-4 right-4 z-10">
                            <span class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                                ⭐ Most Popular
                            </span>
                        </div>
                        @elseif($loop->last)
                        <div class="absolute top-4 right-4 z-10">
                            <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                                🆕 Newly Added
                            </span>
                        </div>
                        @endif

                        <!-- Image Container -->
                        <div class="relative h-64 overflow-hidden">
                            <img
                                src="{{ $room->getFirstMediaUrl('image') ?: asset('images/default-room.jpg') }}"
                                alt="{{ $room->room_type->name }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover/card:scale-110"
                            >
                            <!-- Image Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Quick Info Overlay -->
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between items-center opacity-0 group-hover/card:opacity-100 transition-opacity duration-300">
                                <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2">
                                    <p class="text-sm font-semibold text-gray-800">
                                        RM {{ number_format($room->price_per_night, 2) }} <span class="text-gray-600 font-normal">/ night</span>
                                    </p>
                                </div>
                                <button class="bg-white/90 backdrop-blur-sm rounded-full p-2 text-gray-800 hover:bg-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Title -->
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover/card:text-blue-600 transition-colors">
                                    {{ $room->room_type->name }} Room
                                </h3>
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $room->room_type->description }}
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4">
                                    <div class="text-sm text-gray-600 mb-1">Price per night</div>
                                    <div class="text-2xl font-bold text-gray-800">RM {{ number_format($room->price_per_night, 2) }}</div>
                                </div>
                                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-4">
                                    <div class="text-sm text-gray-600 mb-1">Max occupancy</div>
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                        </svg>
                                        <span class="text-xl font-bold text-gray-800">{{ $room->max_occupancy }} guests</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Amenities -->
                            @if($room->room_type->amenities->count() > 0)
                            <div class="mb-6">
                                <div class="text-sm text-gray-600 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                                    </svg>
                                    Included Amenities
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($room->room_type->amenities->take(4) as $amenity)
                                    <div class="flex items-center bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg px-3 py-2">
                                        @if($amenity->icon)
                                        <span class="mdi {{ $amenity->icon }} text-xl text-blue-600 mr-2"></span>
                                        @endif
                                        <span class="text-sm font-medium text-gray-800">{{ $amenity->name }}</span>
                                    </div>
                                    @endforeach
                                    @if($room->room_type->amenities->count() > 4)
                                    <div class="flex items-center bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg px-3 py-2">
                                        <span class="text-sm font-medium text-gray-800">
                                            +{{ $room->room_type->amenities->count() - 4 }} more
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <!-- CTA Button -->
                            <a href="{{ route('rooms.index', [
                                    'room_types_id' => $room->room_type->id,
                                    'check_in_date' => $filters['check_in_date'] ?? null,
                                    'check_out_date' => $filters['check_out_date'] ?? null,
                                    'occupancy' => $filters['occupancy'] ?? null,
                                ]) }}"
                               class="block w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                    View Available Rooms
                                </span>
                                
                            </a>

                            <!-- Quick Info -->
                            <div class="mt-4 text-center">
                                <p class="text-xs text-gray-500">
                                    <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                    </svg>
                                    Best price guarantee • Free cancellation
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Carousel Dots -->
        @if(count($rooms) > 1)
        <div class="flex justify-center mt-8 space-x-3">
            @foreach ($rooms as $index => $room)
            <button onclick="scrollToSlide({{ $index }})"
                    class="w-3 h-3 rounded-full bg-gray-300 hover:bg-blue-400 transition-colors carousel-dot"
                    data-slide="{{ $index }}">
            </button>
            @endforeach
        </div>
        @endif

        <!-- CTA Section -->
        
    </div>
</div>

<style>
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }
    
    .animate-pulse {
        animation: pulse 1s ease-in-out infinite;
    }
    
    /* Carousel styles */
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .snap-x {
        scroll-snap-type: x mandatory;
    }
    
    .snap-start {
        scroll-snap-align: start;
    }
    
    /* Card hover effects */
    .group\/card {
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Active dot styling */
    .carousel-dot.active {
        background-color: #3b82f6;
        transform: scale(1.2);
    }
    
    /* Smooth scrolling */
    .scroll-smooth {
        scroll-behavior: smooth;
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
        .min-w-\[420px\] {
            min-width: 320px;
        }
        
        .grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('roomCarousel');
        const dots = document.querySelectorAll('.carousel-dot');
        
        // Initialize first dot as active
        if (dots.length > 0) {
            dots[0].classList.add('active');
        }
        
        // Auto-scroll carousel every 5 seconds
        let autoScroll = setInterval(() => {
            scrollCarousel('right');
        }, 5000);
        
        // Pause auto-scroll on hover
        carousel.addEventListener('mouseenter', () => {
            clearInterval(autoScroll);
        });
        
        carousel.addEventListener('mouseleave', () => {
            autoScroll = setInterval(() => {
                scrollCarousel('right');
            }, 5000);
        });
        
        // Update active dot on scroll
        carousel.addEventListener('scroll', updateActiveDot);
        
        // Add scroll animations to cards
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.group\\/card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            card.style.transitionDelay = (index * 0.1) + 's';
            observer.observe(card);
        });
    });
    
    function scrollCarousel(direction) {
        const carousel = document.getElementById('roomCarousel');
        const cardWidth = carousel.querySelector('.snap-start').offsetWidth + 32; // width + gap
        const scrollAmount = cardWidth;
        
        if (direction === 'left') {
            carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        } else {
            carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        }
        
        // Update active dot after scroll
        setTimeout(updateActiveDot, 300);
    }
    
    function scrollToSlide(index) {
        const carousel = document.getElementById('roomCarousel');
        const cardWidth = carousel.querySelector('.snap-start').offsetWidth + 32;
        const scrollPosition = index * cardWidth;
        
        carousel.scrollTo({ left: scrollPosition, behavior: 'smooth' });
        
        // Update active dot
        document.querySelectorAll('.carousel-dot').forEach(dot => {
            dot.classList.remove('active');
        });
        document.querySelector(`.carousel-dot[data-slide="${index}"]`).classList.add('active');
    }
    
    function updateActiveDot() {
        const carousel = document.getElementById('roomCarousel');
        const scrollPosition = carousel.scrollLeft;
        const cardWidth = carousel.querySelector('.snap-start').offsetWidth + 32;
        const activeIndex = Math.round(scrollPosition / cardWidth);
        
        document.querySelectorAll('.carousel-dot').forEach((dot, index) => {
            if (index === activeIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }
    
    // Add favorite functionality
    document.querySelectorAll('button[aria-label="Favorite"]').forEach(button => {
        button.addEventListener('click', function() {
            const icon = this.querySelector('svg');
            if (icon) {
                icon.classList.toggle('fill-red-500');
                icon.classList.toggle('text-red-500');
            }
        });
    });
</script>
@endsection