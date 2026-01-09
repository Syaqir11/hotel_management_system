<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Type</title>
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <x-navbar />

    <div class="max-w-6xl mx-auto px-4 py-10 space-y-8">
        <h1 class="text-3xl font-bold text-gray-800">Available Room Types</h1>

        @foreach ($rooms as $room)
            <div class="bg-white rounded-xl shadow-md p-6 flex flex-col md:flex-row gap-6">

                <!-- Room Image (placeholder for now) -->
                <div class="md:w-1/3">
                    <img 
                        src="{{ $room->getFirstMediaUrl('image') ?: asset('images/default-room.jpg') }}"
                        alt="{{ $room->room_type->name }}"
                        class="w-full h-48 object-cover rounded-lg"
                    >
                </div>

                <!-- Room Info -->
                <div class="md:w-2/3 flex flex-col justify-between">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">
                            {{ $room->room_type->name }} Room
                        </h3>

                        <p class="text-gray-600 mb-3">
                            {{ $room->room_type->description }}
                        </p>

                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 mb-4">
                            <p>
                                <span class="font-medium">Price:</span>
                                RM {{ number_format($room->price_per_night, 2) }} / night
                            </p>
                            <p>
                                <span class="font-medium">Max Occupancy:</span>
                                {{ $room->max_occupancy }} guests
                            </p>
                        </div>

                        @php
                            $roomCount = $room->room_type->room()
                                ->when(isset($filters['occupancy']) && !empty($filters['occupancy']), function ($query) use ($filters) {
                                    $query->where('max_occupancy', '>=', $filters['occupancy']);
                                })
                                ->when(isset($filters['check_in_date']) && isset($filters['check_out_date']), function ($query) use ($filters) {
                                    $query->whereDoesntHave('bookings', function ($q) use ($filters) {
                                        $q->where(function ($query) use ($filters) {
                                            $query->where('check_out_date', '>', $filters['check_in_date'])
                                                  ->where('check_in_date', '<', $filters['check_out_date']);
                                        });
                                    });
                                })
                                ->count();
                        @endphp

                        <p class="text-sm text-gray-500 mb-3">
                            Rooms available: {{ $roomCount }}
                        </p>

                        <!-- Amenities -->
                        <div class="flex flex-wrap gap-3 text-gray-700">
                            @foreach ($room->room_type->amenities as $icon)
                                <span class="mdi {{ $icon->icon }} text-xl"></span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-6">
                        <a 
                            href="{{ route('rooms.index', [
                                'room_types_id' => $room->room_type->id,
                                'check_in_date' => $filters['check_in_date'] ?? null,
                                'check_out_date' => $filters['check_out_date'] ?? null,
                                'occupancy' => $filters['occupancy'] ?? null,
                            ]) }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                        >
                            View Available Rooms
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
