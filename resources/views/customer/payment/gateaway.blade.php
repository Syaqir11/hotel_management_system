@extends('layout.customer')
@section('content')
    <div class="max-w-2xl mx-auto my-10 p-6">
        
        <!-- Success Message -->
        <div class="mb-6 p-6 bg-green-100 border border-green-400 rounded-xl text-center">
            <svg class="w-16 h-16 mx-auto text-green-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <h1 class="text-3xl font-bold text-green-800 mb-2">Payment Successful!</h1>
            <p class="text-green-700">Your booking has been confirmed and paid.</p>
        </div>

        <!-- Payment Details -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Payment Details</h2>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Payment ID:</span>
                    <span class="font-semibold text-gray-800">#{{ $payment->id }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Booking ID:</span>
                    <span class="font-semibold text-gray-800">#{{ $payment->booking_id }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Room Type:</span>
                    <span class="font-semibold text-gray-800">{{ $payment->booking->room->room_type->name }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Check-in:</span>
                    <span class="font-semibold text-gray-800">{{ $payment->booking->check_in_date }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Check-out:</span>
                    <span class="font-semibold text-gray-800">{{ $payment->booking->check_out_date }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Payment Method:</span>
                    <span class="font-semibold text-gray-800">{{ $payment->payment_method }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-4 border-b">
                    <span class="text-gray-600">Amount Paid:</span>
                    <span class="text-2xl font-bold text-green-600">RM {{ number_format($payment->amount_paid, 2) }}</span>
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Status:</span>
                    <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('booking.history')}}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                View My Bookings
            </a>
            <a href="/" class="flex-1 text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                Back to Home
            </a>
        </div>
    </div>
@endsection