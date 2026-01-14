@extends('layout.customer')
@section('content')
    <!-- Search Card -->
    <div class="overflow-y-auto">
        <div class="max-w-5xl mx-auto my-10 bg-white rounded-xl shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Check Room Availability
            </h2>

            <form action="{{ route('room_types.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Check-in Date
                    </label>
                    <input type="date" name="check_in_date"
                        min="{{ now()->toDateString() }}"
                        required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Check-out Date
                    </label>
                    <input type="date" name="check_out_date"
                        required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Occupancy
                    </label>
                    <input type="number" name="occupancy" min="1"
                        placeholder="Guests"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    View Rooms
                </button>
            </form>
        </div>

        <!-- Popular Rooms -->
        <section class="max-w-6xl mx-auto px-4 mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                Popular Rooms
            </h2>
            <p class="text-gray-600 mb-8">
                Explore our most booked and recommended rooms.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Featured -->
                @if($featuredRooms)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative">
                        <img src="{{ $featuredRooms->room_type->getFirstMediaUrl('image') }}"
                            class="h-48 w-full object-cover">
                        <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded">
                            ⭐ Featured
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold">
                            {{ $featuredRooms->room_type->name }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">
                            {{ $featuredRooms->featured_reason ?? 'Most booked this month' }}
                        </p>
                        <p class="font-bold text-gray-800 mb-4">
                            RM {{ number_format($featuredRooms->price_per_night, 2) }} / night
                        </p>

                        <form action="{{ route('booking.create') }}" method="GET">
                            
                            <input type="hidden" name="room_id" id="room_id" value="{{ $bestValueRoom->id }}">
                            <button type="submit"
                                class="w-full md:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out
                                    focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Book Now
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Best Value -->
                @if($bestValueRoom)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative">
                        <img src="{{ $bestValueRoom->getFirstMediaUrl('image') }}"
                            class="h-48 w-full object-cover">
                        <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded">
                            💎 Best Value
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold">
                            {{ $bestValueRoom->room_type->name }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">
                            Best price for comfort
                        </p>
                        <p class="font-bold text-gray-800 mb-4">
                            RM {{ number_format($bestValueRoom->price_per_night, 2) }} / night
                        </p>

                        <form action="{{ route('booking.create') }}" method="GET">
                            
                            <input type="hidden" name="room_id" id="room_id" value="{{ $bestValueRoom->id }}">
                            <button type="submit"
                                class="w-full md:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out
                                    focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Book Now
                            </button>
                        </form>
                        
                    </div>
                </div>
                @endif

                <!-- Premium -->
                @if($premiumRoom)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="relative">
                        <img src="{{ $premiumRoom->room?->getFirstMediaUrl('image') ?: asset('images/default-room.jpg')}}"
                            class="h-48 w-full object-cover">
                        <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded">
                            👑 Premium
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-semibold">
                            {{ $premiumRoom->room_type->name }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">
                            Premium spacious option
                        </p>
                        <p class="font-bold text-gray-800 mb-4">
                            From RM {{ number_format($premiumRoom->price_per_night, 2) }} / night
                        </p>

                        <form action="{{ route('booking.create') }}" method="GET">
                            
                            <input type="hidden" name="room_id" id="room_id" value="{{ $premiumRoom->id }}">
                            <button type="submit"
                                class="w-full md:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out
                                    focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Book Now
                            </button>
                        </form>
                    </div>
                </div>
                @endif
                
            </div>
        </section>
    </div>
        
@endsection