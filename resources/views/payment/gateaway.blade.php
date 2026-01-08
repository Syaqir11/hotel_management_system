<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />

    <h1>Payment Gateway</h1>

    <div style="margin-top: 20px;">
        <p><strong>Booking ID:</strong> {{ $booking_id ?? 'N/A' }}</p>
        <p><strong>Amount to Pay:</strong> RM{{ $amount ?? '0.00' }}</p>
        <p><strong>Payment Method:</strong> {{ $payment_method ?? '-' }}</p>
    </div>

    <div style="margin-top: 30px;">
        <p>This is a demo payment gateway screen. In a real system, you would now redirect the user to a bank/QR/FPX page.</p>
        <p>For now, we will assume the payment is successful once you click the button below.</p>

        <form action="{{ route('homepage.index') }}" method="GET" style="margin-top: 15px;">
            <button type="submit">Finish Payment and Return</button>
        </form>
    </div>
</body>
</html>