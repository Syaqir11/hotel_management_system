<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
</head>
<body>
    <x-navbar />
    <h1>Booking Form</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 16px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="color: green; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" name="room_id" value="{{ old('room_id', $room_id ?? '') }}">

        @if(!isset($room_id))
            <br><label for="room_id">Room ID</label>
            <input type="number" name="room_id" id="room_id" value="{{ old('room_id') }}" required>
        @else
            <br><strong>Room ID:</strong> {{ $room_id }}
        @endif

        <br><label for="name">Name : {{ Auth::user()->name }}</label>
        <br><label for="email">Email : {{ Auth::user()->email }}</label>
        <br><label for="phone">Phone : {{ Auth::user()->phone_number }}</label>
        <br><label for="check_in_date">Check In Date</label>
        <input type="date" name="check_in_date" id="check_in_date" value="{{ old('check_in_date', $check_in_date ?? '') }}" required>
        <br><label for="check_out_date">Check Out Date</label>
        <input type="date" name="check_out_date" id="check_out_date" value="{{ old('check_out_date', $check_out_date ?? '') }}" required>
        <br><button type="submit">Book</button>
    </form>
</body>
</html>