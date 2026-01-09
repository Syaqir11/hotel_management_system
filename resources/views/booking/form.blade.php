<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <div class="max-w-3xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Booking Form</h1>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
            <input type="hidden" name="room_id" value="{{ old('room_id', $room_id ?? '') }}">

            @if(!isset($room_id))
                <div>
                    <label for="room_id" class="block text-gray-700 font-medium mb-1">Room ID</label>
                    <input 
                        type="number" 
                        name="room_id" 
                        id="room_id" 
                        value="{{ old('room_id') }}" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            @else
                <div class="text-gray-700 font-medium">
                    <p>Room ID: <span class="font-bold">{{ $room_id }}</span></p>
                </div>
            @endif

            <div class="text-gray-700">
                <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Phone:</strong> {{ Auth::user()->phone_number }}</p>
            </div>

            <div>
                <label for="check_in_date" class="block text-gray-700 font-medium mb-1">Check In Date</label>
                <input 
                    type="date" 
                    name="check_in_date" 
                    id="check_in_date" 
                    value="{{ old('check_in_date', $check_in_date ?? '') }}" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="check_out_date" class="block text-gray-700 font-medium mb-1">Check Out Date</label>
                <input 
                    type="date" 
                    name="check_out_date" 
                    id="check_out_date" 
                    value="{{ old('check_out_date', $check_out_date ?? '') }}" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
                Book Now
            </button>
        </form>
    </div>
</body>
</html>
