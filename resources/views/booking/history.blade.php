<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <div class="max-w-5xl mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold mb-8 text-gray-800">
            Booking History
        </h2>

        @forelse ($bookings as $booking)
            <div class="bg-white rounded-xl shadow-sm border mb-6 p-6 hover:shadow-md transition">

                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">
                        {{ $booking->room->room_type->name }} Room
                    </h3>

                    <span class="px-3 py-1 text-sm rounded-full
                        {{ $booking->status === \App\Enums\BookingStatus::PENDING ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                        {{ ucfirst(strtolower($booking->status->value ?? $booking->status)) }}
                    </span>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <p>
                        <span class="font-medium text-gray-700">Check-in:</span>
                        {{ $booking->check_in_date }}
                    </p>
                    <p>
                        <span class="font-medium text-gray-700">Check-out:</span>
                        {{ $booking->check_out_date }}
                    </p>
                    <p>
                        <span class="font-medium text-gray-700">Booked at:</span>
                        {{ $booking->created_at->format('h:i:s A') }} · {{ $booking->created_at->format('F j, Y') }}
                    </p>
                    <p>
                        <span class="font-medium text-gray-700">Price:</span>
                        RM {{ $booking->payment->amount ?? '0.00' }}
                    </p>
                    <p>
                        <span class="font-medium text-gray-700">Payment Method:</span>
                        {{ $booking->payment->payment_method ?? 'Cash' }}
                    </p>
                    <p>
                        <span class="font-medium text-gray-700">Payment Status:</span>
                        <span class="{{ ($booking->payment->payment_status ?? 'Pending') === 'Paid' ? 'text-green-600' : 'text-red-500' }}">
                            {{ $booking->payment->payment_status ?? 'Pending' }}
                        </span>
                    </p>
                </div>

                <!-- Actions -->
                <form class="flex gap-3 mt-6">
                    @csrf

                    @if ($booking->status === \App\Enums\BookingStatus::PENDING)
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition"
                        >
                            Check In
                        </button>
                    @endif

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg border border-red-500 text-red-500 text-sm font-medium hover:bg-red-50 transition"
                    >
                        Cancel
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center text-gray-500 py-20">
                No bookings found.
            </div>
        @endforelse
    </div>
</body>
</html>
