<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Type</title>
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />
    <!-- display the available room types -->
    @foreach ($room_types as $room_type)
        <div class="mt-10 border-10 bg-red-200">
            <h3>{{ $room_type->name }} Room</h3>
            <p>Price per night: RM{{ $room_type->price_per_night }}</p>
            <p>Max Occupancy: {{ $room_type->max_occupancy }}</p>

            <!-- display the description for the room type -->
            <div class="mt-2"> <p>Description: {{ $room_type->description }}</p> </div>

            <!-- display the amenities for the room type -->
            

            <p class="text-gray-500"> rooms available: {{ $room_type->room->count() }} </p>
            
                @foreach ($room_type->amenities as $icon) 
   
                    <span class="mdi {{$icon->icon}} icon" style="font-size:24px; color:#000;"></span> 
                @endforeach
            <br>
            <a href="{{ route('rooms.index', [
                'room_types_id' => $room_type->id,
                'check_in_date' => $filters['check_in_date'] ?? null,
                'check_out_date' => $filters['check_out_date'] ?? null,
                'occupancy' => $filters['occupancy'] ?? null,
            ]) }}">View Available Rooms</a>
        </div>
    @endforeach
</body>
</html>