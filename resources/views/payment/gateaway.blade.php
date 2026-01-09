<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <div class="max-w-md mx-auto my-12 p-6 bg-white rounded-xl shadow-md">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Payment Gateway</h1>

        <!-- Payment Info Card -->
        <div class="bg-gray-100 p-4 rounded-lg border border-gray-200 space-y-2">
            <p><strong>Booking ID:</strong> {{ $booking_id ?? 'N/A' }}</p>
            <p><strong>Amount to Pay:</strong> RM{{ number_format($amount ?? 0, 2) }}</p>
            <p><strong>Payment Method:</strong> {{ $payment_method ?? '-' }}</p>
        </div>

        <!-- Instructions -->
        <div class="mt-6 text-gray-700 space-y-2">
            <p>This is a demo payment gateway screen.</p>
            <p>In a real system, you would now redirect the user to a bank, QR, or FPX page.</p>
            <p>For now, we will assume the payment is successful once you click the button below.</p>
        </div>

        <!-- Finish Payment Button -->
        <form action="{{ route('homepage.index') }}" method="GET" class="mt-6">
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
                Finish Payment and Return
            </button>
        </form>
    </div>
</body>
</html>
