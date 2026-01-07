
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <x-navbar />
    <div>
        <form action="{{ route('room_types.index') }}" method="GET">
            @csrf
            <input id="check_in_date" type="date" name="check_in_date" placeholder="Check in date" min="{{ now()->toDateString() }}" required>
            <input id="check_out_date"type="date" name="check_out_date" placeholder="Check out date" required>
            <input id="occupancy" type="number" name="occupancy" placeholder="Occupancy" >
            <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 text-base font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-900">View Room</button>
        </form>
    </div>
    <section>
        <h2>Popular Rooms</h2>
        <div>
            @foreach ($featuredRooms as $room)
            <div>
                <h3>{{ $room->room_type->name }}</h3>
                <div><p>Room picture</p></div>
                <p>RM{{ $room->room_type->price_per_night }} / night</p>
                <p>{{ $room->room_type->max_occupancy }} Adults</p>
                <a href="{{ route('rooms.show',$room->id) }}">Details</a>
            </div>
                
            @endforeach
            
        </div>
    </section>
</body>
</html>