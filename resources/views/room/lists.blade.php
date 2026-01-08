<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Room</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />
    @foreach ($rooms as $room)
        <div class="mt-10 border-10 bg-red-200">
            <h3>Room Num: {{ $room->id ?? 'No type assigned' }}</h3>
            <p>Price per night: RM{{ $room->room_type->price_per_night??'-' }}</p>
            <p>Room Type : {{ $room->room_type->name }}</p>
            <p>Max Occupancy : {{ $room->room_type->max_occupancy }} people</p>
            
            <form action="{{ route('booking.create') }}" method="GET">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">
                <input type="hidden" name="check_in_date" value="{{ request('check_in_date') }}">
                <input type="hidden" name="check_out_date" value="{{ request('check_out_date') }}">
                <button type="submit">Book this room</button>
            </form>
        </div> 
    @endforeach
</body>
</html>