<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Room</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <x-navbar />

    <div class="max-w-6xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            Available Rooms
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rooms as $room)
                <div class="bg-white rounded-xl shadow-md overflow-hidden">

                    <!-- Room Image -->
                    <img 
                        src="{{ 
                            $room->getFirstMediaUrl('image') 
                            ?: $room->room_type->getFirstMediaUrl('image') 
                            ?: asset('images/default-room.jpg') 
                        }}"
                        alt="Room {{ $room->id }}"
                        class="w-full h-48 object-cover transition-transform duration-300 hover:scale-105"
                    >

                    <!-- Room Content -->
                    <div class="p-6 flex flex-col h-full">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">
                                Room #{{ $room->id }}
                            </h3>

                            <div class="space-y-1 text-gray-700 text-sm">
                                <p>
                                    <span class="font-medium">Room Type:</span>
                                    {{ $room->room_type->name }}
                                </p>
                                <p>
                                    <span class="font-medium">Price:</span>
                                    RM {{ number_format($room->price_per_night ?? 0, 2) }} / night
                                </p>
                                <p>
                                    <span class="font-medium">Max Occupancy:</span>
                                    {{ $room->max_occupancy }} people
                                </p>
                            </div>
                        </div>

                        <!-- Book Button -->
                        <form 
                            action="{{ route('booking.create') }}" 
                            method="GET"
                            class="mt-6"
                        >
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            <input type="hidden" name="check_in_date" value="{{ request('check_in_date') }}">
                            <input type="hidden" name="check_out_date" value="{{ request('check_out_date') }}">

                            <button 
                                type="submit"
                                class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition"
                            >
                                Book This Room
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
