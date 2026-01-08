<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />
    <h1>Payment</h1>

    @if(!$booking)
        <p>No booking found for this user.</p>
    @else
        <div class="flex justify-between">
            <div class="">
                <p>Room Type: {{ $booking->room->room_type->name }}</p>
                <p>Room Number: {{ $booking->room->id }}</p>
                <p>Check In Date: {{ $booking->check_in_date }}</p>
                <p>Check Out Date: {{ $booking->check_out_date }}</p>
                <p>Occupancy: {{ $booking->room->room_type->max_occupancy }}</p>
            </div>
            <div class="flex justify-end">
                <form action="{{ route('payment.store') }}" method="POST">
                    @csrf
                    @php
                        $nights = \Carbon\Carbon::parse($booking->check_in_date)
                            ->diffInDays(\Carbon\Carbon::parse($booking->check_out_date));
                        $amount = $booking->room->room_type->price_per_night * max($nights, 1);
                    @endphp
                    <p>Amount: RM{{ $amount }}</p>
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="amount" value="{{ $amount }}">
                    <label for="payment_method">Payment Method:</label>
                    <select name="payment_method" id="payment_method">
                        <option value="QR">QR</option>
                        <option value="CC">CC</option>
                        <option value="Debit">Debit</option>
                    </select>
                    
                    <button type="submit">Pay</button>
                </form>
            </div>
        </div>
    @endif
</body>
</html>