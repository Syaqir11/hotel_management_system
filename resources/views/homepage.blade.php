
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />
    <div class="max-w-4xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Check Room Availability</h2>

        <form action="{{ route('room_types.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf

            <!-- Check-in date -->
            <div class="flex flex-col">
                <label for="check_in_date" class="mb-1 font-medium text-gray-700">Check-in Date</label>
                <input 
                    id="check_in_date" 
                    type="date" 
                    name="check_in_date" 
                    min="{{ now()->toDateString() }}" 
                    required
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:outline-none"
                >
            </div>

            <!-- Check-out date -->
            <div class="flex flex-col">
                <label for="check_out_date" class="mb-1 font-medium text-gray-700">Check-out Date</label>
                <input 
                    id="check_out_date" 
                    type="date" 
                    name="check_out_date" 
                    required
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:outline-none"
                >
            </div>

            <!-- Occupancy -->
            <div class="flex flex-col">
                <label for="occupancy" class="mb-1 font-medium text-gray-700">Occupancy</label>
                <input 
                    id="occupancy" 
                    type="number" 
                    name="occupancy" 
                    min="1"
                    placeholder="Number of Guests"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:outline-none"
                >
            </div>

            <!-- Submit button -->
            <div class="flex justify-center md:justify-start">
                <button 
                    type="submit" 
                    class="w-full md:w-auto px-6 py-2.5 bg-primary-700 hover:bg-primary-800 text-white font-medium rounded-lg focus:ring-4 focus:ring-primary-300 transition-colors"
                >
                    View Rooms
                </button>
            </div>
        </form>
    </div>
    
        <section class="my-12 max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-4 border-b-4 border-primary-500 inline-block pb-2">
                Popular Rooms
            </h2>
            <p class="text-gray-600 mb-8">
                Explore our most booked and recommended rooms. Perfect for any stay!
            </p>
        </section>
        <section class="room-cards-container">
        @if($featuredRooms)

            <div class="featured-room-card">
                <div class="featured-badge">⭐ Featured</div>

                <img 
                    src="{{ $featuredRooms->room_type->getFirstMediaUrl('image')  }}" 
                    alt="{{ $featuredRooms->id }}"
                    class="room-image"
                    >

                <div class="room-body">
                    <h2>{{ $featuredRooms->room_type->name }}</h2>

                    <p class="featured-reason">
                        {{ $featuredRooms->featured_reason ?? 'Most booked this month' }}
                    </p>

                    <p class="price">
                        RM {{ number_format($featuredRooms->price_per_night, 2) }} / night
                    </p>

                    <a href="{{ route('rooms.show', $featuredRooms->id) }}" class="btn-book">
                        Book Now
                    </a>
                </div>
            </div>
        @endif

        @if($bestValueRoom)
            <div class="value-room-card">
                <div class="value-badge">💎 Best Value</div>

                <img 
                    src="{{ $bestValueRoom->getFirstMediaUrl('image') }}" 
                    alt="{{ $bestValueRoom->id}}"
                    class="room-image"
                >
                <div class="room-body">
                    <h2>{{ $bestValueRoom->room_type->name }}</h2>
                    <p class="featured-reason">
                        {{ $bestValueRooms->featured_reason ?? 'Best price' }}
                    </p>
                    <p class="price">RM {{ number_format($bestValueRoom->price_per_night, 2) }} / night</p>

                    <a href="{{ route('rooms.show', $bestValueRoom->id) }}" class="btn-book">
                        Book Now
                    </a>
                </div>
            </div>
        @endif

        @if($premiumRoom)
            <div class="premium-room-card">
                <div class="premium-badge">👑 Can Fit the Most</div>
                <img 
                    src="{{ $premiumRoom->room->getFirstMediaUrl('image') ?: asset('images/default-room.jpg')  }}" 
                    alt="{{ $premiumRoom->room->id }}"
                    class="room-image"
                >
                <div class="room-body">
                    <h2>{{ $premiumRoom->room_type->name }}</h2>
                    <p class="featured-reason">
                        {{ $premiumRoom->featured_reason ?? 'The most exclusive room' }}
                    </p>
                    <p class="price">From RM {{ number_format($premiumRoom->price_per_night, 2) }} / night</p>

                    <a href="{{ route('rooms.show', $premiumRoom->id) }}" class="btn-book">
                        Book Now
                    </a>
                </div>    
            </div>
        @endif
    </section>
</body>
</html>