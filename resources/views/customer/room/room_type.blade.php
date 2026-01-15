@extends('layout.customer')
@section('content')
<x-filterbar/>
<div class="max-w-6xl mx-auto px-4 py-10 space-y-8">
    <h1 class="text-3xl font-bold text-gray-800">
        Available Room Types
    </h1>

    <!-- CAROUSEL -->
    <div class="flex gap-6 overflow-x-auto snap-x snap-mandatory pb-4 scrollbar-hide">
        @foreach ($rooms as $room)
            <div class="min-w-[380px] snap-start bg-white rounded-xl shadow-md p-6 flex flex-col gap-6">

                <!-- Image -->
                <img
                    src="{{ $room->getFirstMediaUrl('image') ?: asset('images/default-room.jpg') }}"
                    alt="{{ $room->room_type->name }}"
                    class="w-full h-48 object-cover rounded-lg"
                >

                <!-- Info -->
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        {{ $room->room_type->name }} Room
                    </h3>

                    <p class="text-gray-600 mb-3">
                        {{ $room->room_type->description }}
                    </p>

                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 mb-4">
                        <p>
                            <span class="font-medium">Price:</span>
                            RM {{ number_format($room->price_per_night, 2) }}
                        </p>
                        <p>
                            <span class="font-medium">Max:</span>
                            {{ $room->max_occupancy }} guests
                        </p>
                    </div>

                    <!-- Amenities -->
                    <div class="flex flex-wrap gap-3 text-gray-700 mb-4">
                        @foreach ($room->room_type->amenities as $icon)
                            <span class="mdi {{ $icon->icon }} text-xl"></span>
                        @endforeach
                    </div>
                </div>

                <!-- Button -->
                <a
                    href="{{ route('rooms.index', [
                        'room_types_id' => $room->room_type->id,
                        'check_in_date' => $filters['check_in_date'] ?? null,
                        'check_out_date' => $filters['check_out_date'] ?? null,
                        'occupancy' => $filters['occupancy'] ?? null,
                    ]) }}"
                    class="text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
                >
                    View Available Rooms
                </a>

            </div>
        @endforeach
    </div>
</div>
@endsection
