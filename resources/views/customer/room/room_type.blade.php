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
                <i class="fas fa-door-closed text-blue-600 mr-2"></i>
                <span class="text-gray-800 font-medium">{{ count($rooms) }} Room Types Available</span>
            </div>
        </div>

        <!-- Carousel Container -->
        <div class="relative group">
            <!-- Navigation Buttons -->
            <button class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all opacity-0 group-hover:opacity-100 hover:scale-110 hidden md:block"
                    onclick="scrollCarousel('left')">
                <i class="fas fa-chevron-left text-blue-600 text-lg"></i>
            </button>
            
            <button class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all opacity-0 group-hover:opacity-100 hover:scale-110 hidden md:block"
                    onclick="scrollCarousel('right')">
                <i class="fas fa-chevron-right text-blue-600 text-lg"></i>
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
                                <i class="fas fa-star mr-2"></i> Most Popular
                            </span>
                        </div>
                        @elseif($loop->last)
                        <div class="absolute top-4 right-4 z-10">
                            <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg flex items-center">
                                <i class="fas fa-badge-check mr-2"></i> Newly Added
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
                                    <i class="far fa-heart"></i>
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
                                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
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
                                        <i class="fas fa-users text-blue-600 mr-2"></i>
                                        <span class="text-xl font-bold text-gray-800">{{ $room->max_occupancy }} guests</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Amenities -->
                            @if($room->room_type->amenities->count() > 0)
                            <div class="mb-6">
                                <div class="text-sm text-gray-600 mb-3 flex items-center">
                                    <i class="fas fa-wifi text-blue-500 mr-2"></i>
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
                                    <i class="fas fa-arrow-right mr-2 transition-transform group-hover:scale-110"></i>
                                    View Available Rooms
                                </span>
                            </a>

                            <!-- Quick Info -->
                            <div class="mt-4 text-center">
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-fire text-orange-500 mr-1"></i>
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
        <div class="mt-16 text-center">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 md:p-12 border border-blue-100">
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                    Can't Decide Which Room?
                </h3>
                <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                    Our friendly staff is here to help you choose the perfect room for your needs.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="tel:+18001234567" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-phone-alt mr-2"></i>
                        Call for Assistance
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
</div>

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
        
        // Add favorite functionality
        document.querySelectorAll('.bg-white\\/90.rounded-full').forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('far');
                    icon.classList.toggle('fas');
                    icon.classList.toggle('text-red-500');
                }
            });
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
</script>
@endsection