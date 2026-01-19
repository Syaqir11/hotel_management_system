@extends('layout.customer')
@section('content')
    @php
        $nights = \Carbon\Carbon::parse($booking->check_in_date)
            ->diffInDays(\Carbon\Carbon::parse($booking->check_out_date));
        $amount = $booking->room->price_per_night * max($nights, 1);
    @endphp
    
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50 py-8 px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Complete Your Payment</h1>
                <p class="text-gray-600">Secure payment for your booking confirmation</p>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- LEFT: Booking Summary Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-6">
                        <!-- Card Header -->
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-4 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm opacity-90">Booking Reference</p>
                                    <p class="font-bold text-lg">#BK-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                                </div>
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-receipt text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                                </svg>
                                Booking Summary
                            </h2>

                            <!-- Room Info -->
                            <div class="mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                <div class="flex items-center mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-bed text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Room Type</p>
                                        <p class="font-bold text-gray-800">{{ $booking->room->room_type->name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-hashtag text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Room Number</p>
                                        <p class="font-bold text-gray-800 text-2xl">#{{ $booking->room->id }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Stay Dates -->
                            <div class="mb-6 p-4 bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl border border-gray-200">
                                <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    Stay Details
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Check-in</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Check-out</span>
                                        <span class="font-semibold text-gray-800">
                                            {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-gray-600">Duration</span>
                                        <span class="font-bold text-blue-600">{{ $nights }} night{{ $nights > 1 ? 's' : '' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="p-4 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-200">
                                <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 100-4 2 2 0 000 4zm7.553 2.106A1 1 0 0014 14h2a1 1 0 00.949-.684l1-3A1 1 0 0017 9h-2.882l-.553-1.105A1 1 0 0013 7h-2a1 1 0 00-.949.684L9 10.316V11h3.5a1 1 0 01.949.684l.5 1.5a1 1 0 01-.316 1.279l-.7.5a1 1 0 11-1.15-1.559l.7-.5a1 1 0 00.316-1.279L12.5 11H9z" clip-rule="evenodd"/>
                                    </svg>
                                    Price Breakdown
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Room rate × {{ $nights }} nights</span>
                                        <span class="font-medium text-gray-800">RM {{ number_format($booking->room->price_per_night * $nights, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2 border-t border-emerald-100">
                                        <span class="text-lg font-bold text-gray-800">Total Amount</span>
                                        <span class="text-2xl font-bold text-emerald-600">RM {{ number_format($amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Badge -->
                            <div class="mt-6 p-3 bg-gradient-to-r from-gray-900 to-gray-800 rounded-xl text-white">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-lock text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium">Secure Payment</p>
                                        <p class="text-xs opacity-90">256-bit SSL encryption</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Payment Methods -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Payment Header -->
                        <div class="bg-gradient-to-r from-emerald-600 to-green-700 p-4 text-white">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                        <i class="fa-solid fa-credit-card text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg">Select Payment Method</p>
                                        <p class="text-sm opacity-90">Choose your preferred payment option</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm opacity-90">Amount Due</p>
                                    <p class="font-bold text-xl">RM {{ number_format($amount, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 md:p-8">
                            <!-- Error Alert -->
                            <div id="payment-error-alert" class="hidden mb-6 p-4 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl shadow-sm animate-shake">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="flex-1">
                                        <p class="font-semibold text-red-800 mb-2">Payment Failed</p>
                                        <ul id="payment-error-list" class="list-disc pl-5 space-y-1 text-red-700"></ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Loading Spinner -->
                            <div id="payment-loading" class="hidden mb-6 text-center py-8">
                                <div class="inline-block relative">
                                    <div class="w-16 h-16 border-4 border-blue-200 rounded-full"></div>
                                    <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full absolute top-0 left-0 animate-spin"></div>
                                </div>
                                <p class="mt-4 text-gray-700 font-medium">Processing your payment...</p>
                                <p class="text-gray-500 text-sm">Please don't close this window</p>
                            </div>

                            <!-- Payment Methods Grid -->
                            <div class="mb-8">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                    Available Payment Methods
                                </h3>

                                <form id="payment-form" class="space-y-6">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                    <input type="hidden" name="amount" value="{{ $amount }}">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- QR Payment -->
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="payment_method" value="QR" class="hidden peer" checked>
                                            <div class="border-2 border-gray-300 rounded-xl p-5 transition-all duration-300 
                                                        peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200
                                                        hover:border-blue-400 hover:shadow-lg group-hover:scale-[1.02]">
                                                <div class="flex items-center justify-center mb-3">
                                                    <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fa-solid fa-qrcode text-white text-2xl"></i>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <p class="font-bold text-gray-800 text-lg">QR Pay</p>
                                                    <p class="text-sm text-gray-600 mt-1">Scan & Pay instantly</p>
                                                    
                                                </div>
                                                <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                                        <i class="fa-solid fa-check text-white text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>

                                        <!-- Debit Card -->
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="payment_method" value="Debit" class="hidden peer">
                                            <div class="border-2 border-gray-300 rounded-xl p-5 transition-all duration-300 
                                                        peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200
                                                        hover:border-blue-400 hover:shadow-lg group-hover:scale-[1.02]">
                                                <div class="flex items-center justify-center mb-3">
                                                    <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fa-solid fa-credit-card text-white text-2xl"></i>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <p class="font-bold text-gray-800 text-lg">Debit Card</p>
                                                    <p class="text-sm text-gray-600 mt-1">Direct bank transfer</p>
                                                </div>
                                                <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                                        <i class="fa-solid fa-check text-white text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>

                                        <!-- Credit Card -->
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="payment_method" value="CC" class="hidden peer">
                                            <div class="border-2 border-gray-300 rounded-xl p-5 transition-all duration-300 
                                                        peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200
                                                        hover:border-blue-400 hover:shadow-lg group-hover:scale-[1.02]">
                                                <div class="flex items-center justify-center mb-3">
                                                    <div class="w-14 h-14 bg-gradient-to-r from-red-500 to-orange-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fa-brands fa-cc-visa text-white text-2xl"></i>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <p class="font-bold text-gray-800 text-lg">Credit Card</p>
                                                    <p class="text-sm text-gray-600 mt-1">Visa/Mastercard/American Express</p>
                                                </div>
                                                <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                                        <i class="fa-solid fa-check text-white text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>

                                        <!-- Cash -->
                                        <label class="relative group cursor-pointer">
                                            <input type="radio" name="payment_method" value="Cash" class="hidden peer">
                                            <div class="border-2 border-gray-300 rounded-xl p-5 transition-all duration-300 
                                                        peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200
                                                        hover:border-blue-400 hover:shadow-lg group-hover:scale-[1.02]">
                                                <div class="flex items-center justify-center mb-3">
                                                    <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                                        <i class="fa-solid fa-money-bill-wave text-white text-2xl"></i>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <p class="font-bold text-gray-800 text-lg">Cash Payment</p>
                                                    <p class="text-sm text-gray-600 mt-1">Pay at hotel reception</p>
                                                </div>
                                                <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                                        <i class="fa-solid fa-check text-white text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Payment Terms -->
                                    <div class="mt-6 p-4 bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl border border-gray-200">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <div class="text-sm text-gray-600">
                                                <p class="font-medium text-gray-800 mb-1">By completing this payment, you agree to:</p>
                                                <ul class="list-disc pl-5 space-y-1 mt-1">
                                                    <li>Our cancellation policy (Free cancellation up to 24 hours before check-in)</li>
                                                    <li>Room rate of RM {{ number_format($booking->room->price_per_night, 2) }} per night</li>
                                                    <li>Check-in after 3:00 PM and check-out before 11:00 AM</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="mt-8">
                                        <button 
                                            type="submit"
                                            id="payment-submit-btn"
                                            class="w-full group relative bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                                        >
                                            <span class="flex items-center justify-center text-lg">
                                                <i class="fa-solid fa-lock mr-3"></i>
                                                Pay RM {{ number_format($amount, 2) }} Now
                                            </span>
                                            
                                        </button>
                                        
                                        <p class="text-center text-gray-500 text-sm mt-3">
                                            <i class="fa-solid fa-shield-alt mr-1"></i>
                                            This is a demo payment. Your card will not be charged.
                                        </p>
                                    </div>
                                </form>
                            </div>

                            <!-- Support Section -->
                            <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5a1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1a1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-gray-800">Need help with payment?</p>
                                        <p class="text-gray-600 text-sm mt-1">Contact our 24/7 support at <span class="font-semibold text-blue-600">1-800-123-4567</span> or email <span class="font-semibold text-blue-600">support@hotel.com</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounceX {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(10px); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-bounce-x {
            animation: bounceX 1s infinite;
        }
        
        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }
        
        /* Sticky sidebar on large screens */
        @media (min-width: 1024px) {
            .sticky {
                position: sticky;
            }
        }
        
        /* Smooth transitions */
        input, button, label, .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Disabled state styling */
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        /* Custom scrollbar for better UX */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* Selection color */
        ::selection {
            background-color: rgba(59, 130, 246, 0.3);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('payment-form');
            const submitBtn = document.getElementById('payment-submit-btn');
            const loading = document.getElementById('payment-loading');
            const errorAlert = document.getElementById('payment-error-alert');
            const errorList = document.getElementById('payment-error-list');

            // Payment Form Submission Handler
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                // Hide previous errors
                errorAlert.classList.add('hidden');
                errorAlert.classList.remove('animate-shake');

                // Show loading state
                loading.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="opacity-70">Processing Payment...</span>';

                try {
                    const formData = new FormData(form);
                    
                    // Debug: Log form data
                    console.log('Payment Form Data:');
                    for (let [key, value] of formData.entries()) {
                        console.log(`${key}: ${value}`);
                    }
                    
                    const response = await fetch('{{ route("payment.store") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': formData.get('_token')
                        },
                        body: formData
                    });

                    const data = await response.json();
                    console.log('Payment Response:', data);

                    if (!response.ok) {
                        // Handle validation errors
                        errorList.innerHTML = '';
                        if (data.errors) {
                            Object.values(data.errors).forEach(errorArray => {
                                errorArray.forEach(error => {
                                    const li = document.createElement('li');
                                    li.textContent = error;
                                    li.className = 'py-1';
                                    errorList.appendChild(li);
                                });
                            });
                        } else if (data.message) {
                            const li = document.createElement('li');
                            li.textContent = data.message;
                            li.className = 'py-1';
                            errorList.appendChild(li);
                        } else {
                            const li = document.createElement('li');
                            li.textContent = 'Payment failed. Please try again.';
                            li.className = 'py-1';
                            errorList.appendChild(li);
                        }
                        errorAlert.classList.remove('hidden');
                        errorAlert.classList.add('animate-shake');
                        
                        // Scroll to error
                        errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return;
                    }
                    
                    // Success - redirect to gateway page
                    if (data.success && data.data.id) {
                        submitBtn.innerHTML = '<span>✓ Payment Successful! Redirecting...</span>';
                        submitBtn.classList.remove('from-emerald-500', 'to-green-600', 'hover:from-emerald-600', 'hover:to-green-700');
                        submitBtn.classList.add('from-green-500', 'to-emerald-600', 'animate-pulse');
                        
                        console.log('Redirecting to gateway:', data.data.id);
                        
                        // Short delay for user feedback
                        setTimeout(() => {
                            window.location.href = `/payment/gateway/${data.data.id}`;
                        }, 1500);
                    }

                } catch (error) {
                    console.error('Payment Error:', error);
                    errorList.innerHTML = `<li class="py-1">Network error: ${error.message}</li>`;
                    errorAlert.classList.remove('hidden');
                    errorAlert.classList.add('animate-shake');
                } finally {
                    // Hide loading, enable button
                    loading.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <span class="flex items-center justify-center text-lg">
                            <i class="fa-solid fa-lock mr-3"></i>
                            Pay RM {{ number_format($amount, 2) }} Now
                        </span>
                    `;
                    submitBtn.classList.remove('from-green-500', 'to-emerald-600', 'animate-pulse');
                    submitBtn.classList.add('from-emerald-500', 'to-green-600', 'hover:from-emerald-600', 'hover:to-green-700');
                }
            });

            // Add animation to payment method selection
            const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    const allLabels = document.querySelectorAll('label[for]');
                    allLabels.forEach(label => {
                        label.style.transform = 'scale(1)';
                    });
                    
                    const selectedLabel = this.closest('label');
                    if (selectedLabel) {
                        selectedLabel.style.transform = 'scale(1.02)';
                    }
                });
            });

            // Add focus styles to form
            form.querySelectorAll('input, button').forEach(el => {
                el.addEventListener('focus', () => {
                    el.classList.add('ring-2', 'ring-blue-300');
                });
                
                el.addEventListener('blur', () => {
                    el.classList.remove('ring-2', 'ring-blue-300');
                });
            });
        });
    </script>
@endsection