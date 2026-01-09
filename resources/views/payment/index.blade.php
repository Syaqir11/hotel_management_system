<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <div class="max-w-3xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Payment</h1>

        @if(!$booking)
            <p class="text-center text-gray-600">No booking found for this user.</p>
        @else
            <!-- Booking Details Card -->
            <div class="mb-6 p-4 bg-gray-100 rounded-lg border border-gray-200 space-y-2">
                <h2 class="text-xl font-semibold text-gray-700">Booking Details</h2>
                <p><strong>Room Type:</strong> {{ $booking->room->room_type->name }}</p>
                <p><strong>Room Number:</strong> {{ $booking->room->id }}</p>
                <p><strong>Check In:</strong> {{ $booking->check_in_date }}</p>
                <p><strong>Check Out:</strong> {{ $booking->check_out_date }}</p>
                <p><strong>Occupancy:</strong> {{ $booking->room->room_type->max_occupancy }}</p>
            </div>

            <!-- Payment Form -->
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <form action="{{ route('payment.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @php
                        $nights = \Carbon\Carbon::parse($booking->check_in_date)
                            ->diffInDays(\Carbon\Carbon::parse($booking->check_out_date));
                        $amount = $booking->room->room_type->price_per_night * max($nights, 1);
                    @endphp

                    <p class="text-lg font-semibold text-gray-800">Amount: RM{{ number_format($amount, 2) }}</p>

                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="amount" value="{{ $amount }}">

                    <div>
                        <label for="payment_method" class="block text-gray-700 font-medium mb-1">Payment Method</label>
                        <select 
                            name="payment_method" 
                            id="payment_method"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="QR">QR</option>
                            <option value="CC">Credit Card</option>
                            <option value="Debit">Debit Card</option>
                        </select>
                    </div>

                    <button 
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                    >
                        Pay Now
                    </button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>
